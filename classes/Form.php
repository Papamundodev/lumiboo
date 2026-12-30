<?php

namespace Theme_base;

defined('ABSPATH') || exit;

class Form
{
    private const ACTION_NAME = 'custom_contact_form';
    private const NONCE_NAME = 'custom_contact_form';
    private const HONEYPOT_FIELD = 'cf_honeypot';
    private const TURNSTILE_CONTACT_ACTION = 'contact';

    private const SR_ACTION_NAME = 'special_request_form';
    private const SR_NONCE_NAME = 'special_request_form';
    private const SR_NONCE_FIELD = 'sr_nonce';
    private const SR_HONEYPOT_FIELD = 'sr_honeypot';
    private const TURNSTILE_SR_ACTION = 'special_request';
    private const SR_FLASH_QUERY_VAR = 'sr_state';
    private const SR_FLASH_PREFIX = 'lumiboo_sr_flash_';
    private const SR_FLASH_TTL = 180;
    private const SR_DEFAULT_LUMIBOO_MAX = 9;

    private const RATE_LIMIT_PREFIX = 'lumiboo_form_rl_';
    private const RATE_LIMIT_MAX = 5;
    private const RATE_LIMIT_WINDOW = 600;

    private const ACF_GROUP_KEY = 'group_6f0a1b2c3d4e5';
    private const ACF_JSON_FILE = '/acf/form.json';

    private static ?array $srFlashCache = null;

    public static function register(): void
    {
        add_action('acf/init', [self::class, 'registerAcfGroup']);
        add_action('admin_post_' . self::ACTION_NAME, [self::class, 'handleSubmission']);
        add_action('admin_post_nopriv_' . self::ACTION_NAME, [self::class, 'handleSubmission']);
        add_action('admin_post_' . self::SR_ACTION_NAME, [self::class, 'handleSpecialRequestSubmission']);
        add_action('admin_post_nopriv_' . self::SR_ACTION_NAME, [self::class, 'handleSpecialRequestSubmission']);
    }

    public static function render(): void
    {
        self::enqueueAssets();
        get_template_part('partials/form');
    }

    public static function renderMessages(): void
    {
        get_template_part('partials/form-messages');
    }

    public static function renderSpecialRequest(): void
    {
        self::enqueueAssets();
        get_template_part('partials/form-special-request', null, [
            'config' => self::getSpecialRequestConfig(),
            'flash'  => self::getSpecialRequestFlash(),
        ]);
    }

    public static function renderSpecialRequestMessages(): void
    {
        get_template_part('partials/form-messages', null, [
            'context'         => 'special_request',
            'flash'           => self::getSpecialRequestFlash(),
            'success_message' => self::getSpecialRequestConfig()['success_message'],
        ]);
    }

    /**
     * Returns configuration & labels for the "Demandes spéciales" page/form from ACF options,
     * falling back to the default French copy.
     */
    public static function getSpecialRequestConfig(): array
    {
        $get_opt = static function (string $name) {
            return function_exists('get_field') ? get_field($name, 'option') : null;
        };

        $default_labels = [
            'block_request'         => __('Votre demande', 'lumiboo'),
            'block_contact'         => __('Vos coordonnées', 'lumiboo'),
            'first_name'            => __('Prénom', 'lumiboo'),
            'last_name'             => __('Nom', 'lumiboo'),
            'company'               => __('Entreprise', 'lumiboo'),
            'email'                 => __('Email', 'lumiboo'),
            'phone'                 => __('Téléphone', 'lumiboo'),
            'address'               => __('Adresse', 'lumiboo'),
            'event_type'            => __('Type d\'événement', 'lumiboo'),
            'lumiboo_premium_count' => __('Nombre de Lumiboo Premium souhaités', 'lumiboo'),
            'premium_formula'       => __('Formule Premium souhaitée', 'lumiboo'),
            'lumiboo_nova_count'    => __('Nombre de Lumiboo Nova souhaités', 'lumiboo'),
            'lumiboo_studio_count'  => __('Nombre de Lumiboo Studio souhaités', 'lumiboo'),
            'days_count'            => __('Nombre de jours d’utilisation', 'lumiboo'),
            'date_from'             => __('Du', 'lumiboo'),
            'date_to'               => __('Au', 'lumiboo'),
            'delivery_address'      => __('Adresse de livraison', 'lumiboo'),
            'message'               => __('Besoin de nous communiquer d\'autres informations ?', 'lumiboo'),
            'submit'                => __('Envoyer', 'lumiboo'),
        ];

        $raw_labels = $get_opt('sr_labels');
        $labels = $default_labels;
        if (is_array($raw_labels)) {
            foreach ($default_labels as $key => $fallback) {
                $candidate = isset($raw_labels[$key]) && is_string($raw_labels[$key]) ? trim($raw_labels[$key]) : '';
                if ($candidate !== '') {
                    $labels[$key] = $candidate;
                }
            }
        }

        $raw_title = $get_opt('sr_title');
        $title = (is_string($raw_title) && trim($raw_title) !== '')
            ? trim($raw_title)
            : __('Demandes spéciales', 'lumiboo');

        $default_intro = sprintf(
            "<p>%s</p>\n<p>%s</p>",
            __('Tu organises un événement de grande envergure nécessitant plusieurs Lumiboo ou sur plusieurs jours?', 'lumiboo'),
            sprintf(
                __('Remplis ce formulaire pour obtenir un devis avantageux. Le tarif de location est dégressif %s', 'lumiboo'),
                '<strong>' . __('dès le deuxième jour.', 'lumiboo') . '</strong>'
            )
        );
        $raw_intro = $get_opt('sr_intro');
        $intro = (is_string($raw_intro) && trim($raw_intro) !== '')
            ? $raw_intro
            : $default_intro;

        $raw_success = $get_opt('sr_success_message');
        $success_message = (is_string($raw_success) && trim($raw_success) !== '')
            ? trim($raw_success)
            : __('Votre demande a été envoyée avec succès. Nous vous répondrons bientôt.', 'lumiboo');

        return [
            'title'           => $title,
            'intro'           => $intro,
            'lumiboo_max'     => self::getMaxLumibooCount(),
            'labels'          => $labels,
            'success_message' => $success_message,
        ];
    }

    public static function getMaxLumibooCount(): int
    {
        $raw = function_exists('get_field') ? get_field('sr_lumiboo_max', 'option') : null;
        $max = is_numeric($raw) ? (int) $raw : self::SR_DEFAULT_LUMIBOO_MAX;

        if ($max < 1) {
            return self::SR_DEFAULT_LUMIBOO_MAX;
        }

        return min($max, 50);
    }

    /**
     * Reads and immediately deletes the one-time validation state transient so no PII is kept in URLs.
     * Cached in memory for the current request so both message banner and form partial can read it.
     */
    public static function getSpecialRequestFlash(): array
    {
        if (self::$srFlashCache !== null) {
            return self::$srFlashCache;
        }

        self::$srFlashCache = [
            'errors' => [],
            'values' => [],
        ];

        if (! isset($_GET[self::SR_FLASH_QUERY_VAR]) || ! is_string($_GET[self::SR_FLASH_QUERY_VAR])) {
            return self::$srFlashCache;
        }

        $token = sanitize_text_field(wp_unslash($_GET[self::SR_FLASH_QUERY_VAR]));
        if (! preg_match('/^[a-zA-Z0-9]{20}$/', $token)) {
            return self::$srFlashCache;
        }

        $transient_key = self::SR_FLASH_PREFIX . $token;
        $stored = get_transient($transient_key);
        delete_transient($transient_key);

        if (is_array($stored)) {
            self::$srFlashCache = [
                'errors' => isset($stored['errors']) && is_array($stored['errors']) ? $stored['errors'] : [],
                'values' => isset($stored['values']) && is_array($stored['values']) ? $stored['values'] : [],
            ];
        }

        return self::$srFlashCache;
    }

    private static function enqueueAssets(): void
    {
        if (is_admin()) {
            return;
        }
        if (function_exists('is_checkout') && is_checkout()) {
            return;
        }
        if (function_exists('is_order_received_page') && is_order_received_page()) {
            return;
        }

        $vite = Vite::instance();
        if ($vite instanceof Vite) {
            $vite->enqueueNamed('contact-form');
        }
    }

    public static function registerAcfGroup(): void
    {
        if (! function_exists('acf_add_local_field_group')) {
            return;
        }

        if (self::acfGroupExistsInDatabase()) {
            return;
        }

        foreach (self::readAcfGroups() as $group) {
            acf_add_local_field_group($group);
        }
    }

    private static function acfGroupExistsInDatabase(): bool
    {
        global $wpdb;

        $id = $wpdb->get_var($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts}
             WHERE post_type = 'acf-field-group' AND post_name = %s
             LIMIT 1",
            self::ACF_GROUP_KEY
        ));

        return ! empty($id);
    }

    /**
     * @return array<int, array>
     */
    private static function readAcfGroups(): array
    {
        $path = get_template_directory() . self::ACF_JSON_FILE;
        if (! is_readable($path)) {
            return [];
        }

        $groups = json_decode((string) file_get_contents($path), true);

        return is_array($groups) ? $groups : [];
    }

    public static function handleSubmission(): void
    {
        if (! self::isPostRequest() || ! self::verifySecurity()) {
            self::redirectError('security');
            return;
        }

        if (! self::checkHoneypot(self::HONEYPOT_FIELD)) {
            self::redirectError('spam');
            return;
        }

        if (! self::checkRateLimit('contact')) {
            self::redirectError('rate_limit');
            return;
        }

        if (! self::verifyTurnstile(self::TURNSTILE_CONTACT_ACTION)) {
            self::redirectError('spam');
            return;
        }

        $data = self::sanitizeInputs();
        $errors = self::validateInputs($data);

        if (! empty($errors)) {
            self::redirectValidationErrors($errors);
            return;
        }

        if (self::sendEmail($data)) {
            self::redirectSuccess();
        } else {
            self::redirectError('email_failed');
        }
    }

    public static function handleSpecialRequestSubmission(): void
    {
        if (! self::isPostRequest() || ! self::verifySpecialRequestSecurity()) {
            self::redirectSpecialRequestError('security');
            return;
        }

        if (! self::checkHoneypot(self::SR_HONEYPOT_FIELD)) {
            self::redirectSpecialRequestError('spam');
            return;
        }

        if (! self::checkRateLimit('special_request')) {
            self::redirectSpecialRequestError('rate_limit');
            return;
        }

        if (! self::verifyTurnstile(self::TURNSTILE_SR_ACTION)) {
            self::redirectSpecialRequestError('spam');
            return;
        }

        $data = self::sanitizeSpecialRequestInputs();
        $errors = self::validateSpecialRequestInputs($data);

        if (! empty($errors)) {
            self::redirectSpecialRequestValidationErrors($errors, $data);
            return;
        }

        if (self::sendSpecialRequestEmail($data)) {
            self::redirectSpecialRequestSuccess();
        } else {
            self::redirectSpecialRequestError('email_failed');
        }
    }

    private static function isPostRequest(): bool
    {
        $method = isset($_SERVER['REQUEST_METHOD']) && is_string($_SERVER['REQUEST_METHOD'])
            ? strtoupper($_SERVER['REQUEST_METHOD'])
            : '';

        return $method === 'POST';
    }

    /**
     * Safely reads a scalar string from $_POST (immune to array-injection like field[]=x).
     */
    private static function postString(string $key): string
    {
        if (! isset($_POST[$key]) || ! is_string($_POST[$key])) {
            return '';
        }

        return wp_unslash($_POST[$key]);
    }

    private static function verifySecurity(): bool
    {
        $nonce = sanitize_text_field(self::postString('cf_nonce'));
        return $nonce !== '' && (bool) wp_verify_nonce($nonce, self::NONCE_NAME);
    }

    private static function verifySpecialRequestSecurity(): bool
    {
        $nonce = sanitize_text_field(self::postString(self::SR_NONCE_FIELD));
        return $nonce !== '' && (bool) wp_verify_nonce($nonce, self::SR_NONCE_NAME);
    }

    private static function checkHoneypot(string $field_name): bool
    {
        if (isset($_POST[$field_name]) && ! is_string($_POST[$field_name])) {
            return false;
        }

        return self::postString($field_name) === '';
    }

    /**
     * Native transient-based IP rate limiter keyed on REMOTE_ADDR (cannot be spoofed via X-Forwarded-For).
     */
    private static function checkRateLimit(string $bucket): bool
    {
        $remote_addr = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
            ? trim($_SERVER['REMOTE_ADDR'])
            : '';

        $ip = filter_var($remote_addr, FILTER_VALIDATE_IP) ? $remote_addr : 'unknown';
        $key = self::RATE_LIMIT_PREFIX . sanitize_key($bucket) . '_' . substr(wp_hash($ip), 0, 24);

        $attempts = (int) get_transient($key);
        if ($attempts >= self::RATE_LIMIT_MAX) {
            return false;
        }

        set_transient($key, $attempts + 1, self::RATE_LIMIT_WINDOW);

        return true;
    }

    private static function verifyTurnstile(string $form_action): bool
    {
        if (! function_exists('cfturnstile_check')) {
            return false;
        }

        $result = cfturnstile_check('', $form_action);

        return is_array($result) && ! empty($result['success']);
    }

    private static function sanitizeInputs(): array
    {
        $phone_raw = self::postString('cf_phone');
        $phone = preg_replace('/[^0-9+]/', '', $phone_raw) ?? '';

        $event_type_raw = (int) self::postString('cf_event_type');
        $event_type = self::whitelistEventType($event_type_raw);

        $client_type_raw = sanitize_text_field(self::postString('cf_client_type'));
        $client_type = in_array($client_type_raw, ['particulier', 'entreprise'], true) ? $client_type_raw : '';

        return [
            'name'        => sanitize_text_field(self::postString('cf_name')),
            'email'       => sanitize_email(self::postString('cf_email')),
            'phone'       => sanitize_text_field($phone),
            'message'     => sanitize_textarea_field(self::postString('cf_message')),
            'event_type'  => $event_type,
            'client_type' => $client_type,
        ];
    }

    private static function parseOptionalCount(string $key): int
    {
        $raw = trim(self::postString($key));
        if ($raw === '') {
            return 0;
        }

        return preg_match('/^\d+$/', $raw) ? (int) $raw : -1;
    }

    private static function sanitizeSpecialRequestInputs(): array
    {
        $phone_raw = self::postString('sr_phone');
        $phone = preg_replace('/[^0-9+]/', '', $phone_raw) ?? '';

        $days_raw = trim(self::postString('sr_days_count'));
        $days_count = preg_match('/^\d+$/', $days_raw) ? (int) $days_raw : 0;

        return [
            'first_name'            => trim(sanitize_text_field(self::postString('sr_first_name'))),
            'last_name'             => trim(sanitize_text_field(self::postString('sr_last_name'))),
            'company'               => trim(sanitize_text_field(self::postString('sr_company'))),
            'email'                 => trim(sanitize_email(self::postString('sr_email'))),
            'phone'                 => sanitize_text_field($phone),
            'address'               => trim(sanitize_text_field(self::postString('sr_address'))),
            'event_type'            => trim(sanitize_text_field(self::postString('sr_event_type'))),
            'lumiboo_premium_count' => self::parseOptionalCount('sr_lumiboo_premium_count'),
            'premium_formula'       => strtolower(trim(sanitize_text_field(self::postString('sr_premium_formula')))),
            'lumiboo_nova_count'    => self::parseOptionalCount('sr_lumiboo_nova_count'),
            'lumiboo_studio_count'  => self::parseOptionalCount('sr_lumiboo_studio_count'),
            'days_count'            => $days_count,
            'date_from'             => trim(sanitize_text_field(self::postString('sr_date_from'))),
            'date_to'               => trim(sanitize_text_field(self::postString('sr_date_to'))),
            'delivery_address'      => trim(sanitize_text_field(self::postString('sr_delivery_address'))),
            'message'               => trim(sanitize_textarea_field(self::postString('sr_message'))),
        ];
    }

    /**
     * Only accept event_type values that are in the LP relationship. Anything
     * else silently falls back to 0 (not sent).
     */
    private static function whitelistEventType(int $event_type_id): int
    {
        if ($event_type_id <= 0) {
            return 0;
        }

        $pages = function_exists('get_field') ? get_field('form_lp_pages', 'option') : null;
        if (empty($pages) || ! is_array($pages)) {
            return 0;
        }

        foreach ($pages as $page) {
            $id = $page instanceof \WP_Post ? (int) $page->ID : (int) ($page['ID'] ?? $page);
            if ($id === $event_type_id) {
                return $event_type_id;
            }
        }

        return 0;
    }

    private static function validateInputs(array $data): array
    {
        $errors = [];

        if (empty($data['name']) || mb_strlen($data['name']) > 150) {
            $errors[] = 'name';
        }

        if (empty($data['email']) || mb_strlen($data['email']) > 254 || ! is_email($data['email'])) {
            $errors[] = 'email';
        }

        if (empty($data['phone']) || ! preg_match('/^\+?[0-9]{8,15}$/', $data['phone'])) {
            $errors[] = 'phone';
        }

        if (empty($data['message']) || mb_strlen($data['message']) > 5000) {
            $errors[] = 'message';
        }

        return $errors;
    }

    private static function validateSpecialRequestInputs(array $data): array
    {
        $errors = [];

        if ($data['first_name'] === '' || mb_strlen($data['first_name']) > 100) {
            $errors[] = 'first_name';
        }

        if ($data['last_name'] === '' || mb_strlen($data['last_name']) > 100) {
            $errors[] = 'last_name';
        }

        if ($data['company'] !== '' && mb_strlen($data['company']) > 150) {
            $errors[] = 'company';
        }

        if ($data['email'] === '' || mb_strlen($data['email']) > 254 || ! is_email($data['email'])) {
            $errors[] = 'email';
        }

        if ($data['phone'] === '' || ! preg_match('/^\+?[0-9]{8,15}$/', $data['phone'])) {
            $errors[] = 'phone';
        }

        if ($data['address'] === '' || mb_strlen($data['address']) > 255) {
            $errors[] = 'address';
        }

        if ($data['event_type'] !== '' && mb_strlen($data['event_type']) > 150) {
            $errors[] = 'event_type';
        }

        $max_lumiboo = self::getMaxLumibooCount();
        if ($data['lumiboo_premium_count'] < 0 || $data['lumiboo_premium_count'] > $max_lumiboo) {
            $errors[] = 'lumiboo_premium_count';
        }

        if ($data['premium_formula'] !== '' && ! in_array($data['premium_formula'], ['lite', 'pro', 'ultra'], true)) {
            $errors[] = 'premium_formula';
        }

        if ($data['lumiboo_nova_count'] < 0 || $data['lumiboo_nova_count'] > $max_lumiboo) {
            $errors[] = 'lumiboo_nova_count';
        }

        if ($data['lumiboo_studio_count'] < 0 || $data['lumiboo_studio_count'] > $max_lumiboo) {
            $errors[] = 'lumiboo_studio_count';
        }

        if ($data['days_count'] < 1 || $data['days_count'] > 365) {
            $errors[] = 'days_count';
        }

        $dt_from = self::parseStrictDate($data['date_from']);
        if (! $dt_from) {
            $errors[] = 'date_from';
        }

        $dt_to = self::parseStrictDate($data['date_to']);
        if (! $dt_to) {
            $errors[] = 'date_to';
        }

        if ($dt_from && $dt_to && $dt_to < $dt_from) {
            $errors[] = 'date_range';
        }

        if ($data['delivery_address'] === '' || mb_strlen($data['delivery_address']) > 255) {
            $errors[] = 'delivery_address';
        }

        if ($data['message'] !== '' && mb_strlen($data['message']) > 5000) {
            $errors[] = 'message';
        }

        return $errors;
    }

    private static function parseStrictDate(string $value): ?\DateTimeImmutable
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (! $dt || $dt->format('Y-m-d') !== $value) {
            return null;
        }

        return $dt;
    }

    /**
     * Strips CR/LF, control characters, and angle brackets to prevent email header injection.
     */
    private static function sanitizeHeaderText(string $value): string
    {
        $clean = preg_replace('/[\r\n\t\x00-\x1F\x7F<>"]+/u', ' ', $value) ?? '';
        return trim(preg_replace('/\s+/u', ' ', $clean) ?? '');
    }

    private static function buildMailHeaders(string $reply_name, string $reply_email): array
    {
        $safe_reply_name = self::sanitizeHeaderText($reply_name);
        $safe_reply_email = sanitize_email($reply_email);

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
        ];

        $from_email = sanitize_email((string) get_option('woocommerce_email_from_address', ''));
        if (is_email($from_email)) {
            $from_name = self::sanitizeHeaderText(
                wp_specialchars_decode((string) get_option('woocommerce_email_from_name', ''), ENT_QUOTES)
            );
            $headers[] = $from_name !== ''
                ? sprintf('From: "%s" <%s>', $from_name, $from_email)
                : sprintf('From: %s', $from_email);
        }

        if (is_email($safe_reply_email)) {
            $headers[] = sprintf('Reply-To: "%s" <%s>', $safe_reply_name !== '' ? $safe_reply_name : $safe_reply_email, $safe_reply_email);
        }

        return $headers;
    }

    private static function sendEmail(array $data): bool
    {
        $email_to = function_exists('get_field') ? get_field('form_email_to', 'option') : '';
        $to = (! empty($email_to) && is_email($email_to)) ? sanitize_email($email_to) : get_option('admin_email');
        $subject = sprintf('Nouveau message de %s', self::sanitizeHeaderText($data['name']));

        $headers = self::buildMailHeaders($data['name'], $data['email']);

        $event_label = '';
        if (! empty($data['event_type'])) {
            $event_label = get_the_title($data['event_type']);
        }

        $client_label = '';
        if ($data['client_type'] === 'particulier') {
            $client_label = 'Particulier';
        } elseif ($data['client_type'] === 'entreprise') {
            $client_label = 'Entreprise';
        }

        $rows = '';
        $rows .= self::emailRow('Nom', esc_html($data['name']));
        $rows .= self::emailRow('Email', self::emailLink('mailto:' . $data['email'], $data['email']));
        $rows .= self::emailRow('Téléphone', self::emailLink('tel:' . $data['phone'], $data['phone']));
        if ($event_label !== '') {
            $rows .= self::emailRow('Type d\'événement', esc_html($event_label));
        }
        if ($client_label !== '') {
            $rows .= self::emailRow('Type de client', esc_html($client_label));
        }

        $content = self::emailSection('Coordonnées', $rows)
            . self::emailMessageBox('Message', $data['message']);

        $message_body = self::wrapEmailLayout(
            'Nouveau message',
            sprintf('Envoyé par %s', $data['name']),
            $content,
            $data['email'],
            $data['name']
        );

        return wp_mail($to, $subject, $message_body, $headers);
    }

    private static function sendSpecialRequestEmail(array $data): bool
    {
        $sr_email = function_exists('get_field') ? get_field('sr_email_to', 'option') : '';
        $fallback_email = function_exists('get_field') ? get_field('form_email_to', 'option') : '';

        if (is_string($sr_email) && is_email($sr_email)) {
            $to = sanitize_email($sr_email);
        } elseif (is_string($fallback_email) && is_email($fallback_email)) {
            $to = sanitize_email($fallback_email);
        } else {
            $to = sanitize_email((string) get_option('admin_email'));
        }

        $full_name = trim($data['first_name'] . ' ' . $data['last_name']);
        $subject = sprintf('Demande spéciale de %s', self::sanitizeHeaderText($full_name));
        $headers = self::buildMailHeaders($full_name, $data['email']);

        $dt_from = self::parseStrictDate($data['date_from']);
        $dt_to = self::parseStrictDate($data['date_to']);
        $formatted_from = $dt_from ? $dt_from->format('d.m.Y') : $data['date_from'];
        $formatted_to = $dt_to ? $dt_to->format('d.m.Y') : $data['date_to'];

        $formula_labels = [
            'lite'  => 'Lite',
            'pro'   => 'Pro',
            'ultra' => 'Ultra',
        ];
        $formula_label = $formula_labels[$data['premium_formula']] ?? '';

        $request_rows = '';
        if ($data['event_type'] !== '') {
            $request_rows .= self::emailRow('Type d\'événement', esc_html($data['event_type']));
        }
        $request_rows .= self::emailRow('Lumiboo Premium', self::emailBadge((string) $data['lumiboo_premium_count']));
        if ($formula_label !== '') {
            $request_rows .= self::emailRow('Formule Premium', self::emailBadge($formula_label, true));
        }
        $request_rows .= self::emailRow('Lumiboo Nova', self::emailBadge((string) $data['lumiboo_nova_count']));
        $request_rows .= self::emailRow('Lumiboo Studio', self::emailBadge((string) $data['lumiboo_studio_count']));
        $request_rows .= self::emailRow('Nombre de jours d’utilisation', esc_html((string) $data['days_count']));
        $request_rows .= self::emailRow('Période', esc_html(sprintf('Du %s au %s', $formatted_from, $formatted_to)));
        $request_rows .= self::emailRow('Adresse de livraison', esc_html($data['delivery_address']));

        $contact_rows = '';
        $contact_rows .= self::emailRow('Prénom', esc_html($data['first_name']));
        $contact_rows .= self::emailRow('Nom', esc_html($data['last_name']));
        if ($data['company'] !== '') {
            $contact_rows .= self::emailRow('Entreprise', esc_html($data['company']));
        }
        $contact_rows .= self::emailRow('Email', self::emailLink('mailto:' . $data['email'], $data['email']));
        $contact_rows .= self::emailRow('Téléphone', self::emailLink('tel:' . $data['phone'], $data['phone']));
        $contact_rows .= self::emailRow('Adresse', esc_html($data['address']));

        $content = self::emailSection('Votre demande', $request_rows);
        if ($data['message'] !== '') {
            $content .= self::emailMessageBox('Infos complémentaires', $data['message']);
        }
        $content .= self::emailSection('Vos coordonnées', $contact_rows);

        $message_body = self::wrapEmailLayout(
            'Demande spéciale',
            sprintf('De %s', $full_name),
            $content,
            $data['email'],
            $full_name
        );

        return wp_mail($to, $subject, $message_body, $headers);
    }

    private static function emailRow(string $label, string $value): string
    {
        return '<tr>'
            . '<td style="padding:10px 12px 10px 0;border-bottom:1px solid #faeedf;color:#726c7d;font-size:14px;vertical-align:top;width:46%;">'
            . esc_html($label)
            . '</td>'
            . '<td style="padding:10px 0;border-bottom:1px solid #faeedf;color:#17194a;font-size:14px;font-weight:600;vertical-align:top;">'
            . $value
            . '</td>'
            . '</tr>';
    }

    private static function emailLink(string $href, string $label): string
    {
        return sprintf(
            '<a href="%s" style="color:#95003f;text-decoration:none;font-weight:600;">%s</a>',
            esc_attr($href),
            esc_html($label)
        );
    }

    private static function emailBadge(string $text, bool $highlight = false): string
    {
        $bg = $highlight ? '#ffeff7' : '#ffebc8';
        $color = '#95003f';

        return sprintf(
            '<span style="display:inline-block;padding:2px 10px;border-radius:999px;background-color:%s;color:%s;font-size:13px;font-weight:700;">%s</span>',
            $bg,
            $color,
            esc_html($text)
        );
    }

    private static function emailSection(string $heading, string $rows): string
    {
        return '<div style="margin-bottom:24px;">'
            . '<h2 style="margin:0 0 12px 0;padding-bottom:8px;border-bottom:2px solid #ffebc8;color:#95003f;font-family:Georgia,\'Times New Roman\',serif;font-size:18px;font-weight:400;">'
            . esc_html($heading)
            . '</h2>'
            . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;">'
            . $rows
            . '</table>'
            . '</div>';
    }

    private static function emailMessageBox(string $title, string $text): string
    {
        return '<div style="margin:0 0 24px 0;padding:14px 16px;background-color:#fff9f6;border-left:3px solid #95003f;border-radius:0 10px 10px 0;">'
            . '<div style="margin:0 0 6px 0;color:#95003f;font-size:12px;font-weight:700;letter-spacing:0.6px;text-transform:uppercase;">'
            . esc_html($title)
            . '</div>'
            . '<div style="color:#17194a;font-size:14px;line-height:1.6;">'
            . nl2br(esc_html($text))
            . '</div>'
            . '</div>';
    }

    private static function wrapEmailLayout(string $title, string $subtitle, string $content, string $reply_email = '', string $reply_name = ''): string
    {
        $site_name = (string) wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
        if ($site_name === '') {
            $site_name = 'Lumiboo';
        }

        $cta = '';
        if (is_email($reply_email)) {
            $cta_label = $reply_name !== '' ? sprintf('Répondre à %s', $reply_name) : 'Répondre';
            $cta = '<div style="margin-top:8px;text-align:center;">'
                . sprintf(
                    '<a href="mailto:%s" style="display:inline-block;padding:12px 26px;background-color:#95003f;color:#ffffff;text-decoration:none;border-radius:999px;font-size:14px;font-weight:700;">%s</a>',
                    esc_attr($reply_email),
                    esc_html($cta_label)
                )
                . '</div>';
        }

        return '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>'
            . '<body style="margin:0;padding:0;background-color:#fff9f6;color:#17194a;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Arial,sans-serif;">'
            . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#fff9f6;padding:28px 16px;">'
            . '<tr><td align="center">'
            . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;background-color:#ffffff;border-radius:20px;border:1px solid #edd6ae;overflow:hidden;">'
            . '<tr><td style="padding:26px 28px;background-color:#95003f;">'
            . '<div style="color:#ffebc8;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;">' . esc_html($site_name) . '</div>'
            . '<h1 style="margin:6px 0 4px 0;color:#ffffff;font-family:Georgia,\'Times New Roman\',serif;font-size:24px;font-weight:400;line-height:1.25;">' . esc_html($title) . '</h1>'
            . '<div style="color:#ffeff7;font-size:14px;">' . esc_html($subtitle) . '</div>'
            . '</td></tr>'
            . '<tr><td style="height:4px;background-color:#ffebc8;font-size:0;line-height:0;">&nbsp;</td></tr>'
            . '<tr><td style="padding:28px 28px 24px 28px;">'
            . $content
            . $cta
            . '</td></tr>'
            . '<tr><td style="padding:14px 28px;background-color:#faeedf;color:#726c7d;font-size:12px;text-align:center;">'
            . esc_html($site_name) . ' · ' . esc_html(wp_date('d.m.Y à H:i'))
            . '</td></tr>'
            . '</table>'
            . '</td></tr></table>'
            . '</body></html>';
    }

    private static function getFormAnchor(): string
    {
        return '#cf-form-messages';
    }

    private static function getSpecialRequestAnchor(): string
    {
        return '#sr-form-messages';
    }

    /**
     * Resolve the redirect target: hidden redirect field (validated against the
     * site), then HTTP_REFERER, then home_url().
     */
    private static function getRedirectBase(string $redirect_field = 'cf_redirect'): string
    {
        $home = home_url('/');

        $candidate = esc_url_raw(self::postString($redirect_field));
        if ($candidate !== '') {
            $safe = wp_validate_redirect($candidate, '');
            if ($safe !== '') {
                return $safe;
            }
        }

        $referer = wp_get_referer();
        if ($referer) {
            $safe_referer = wp_validate_redirect($referer, '');
            if ($safe_referer !== '') {
                return $safe_referer;
            }
        }

        return $home;
    }

    private static function buildRedirectUrl(array $params, string $redirect_field = 'cf_redirect', string $anchor = ''): string
    {
        $base = self::getRedirectBase($redirect_field);
        $base = (string) strtok($base, '#');
        $base = remove_query_arg(
            ['form_errors', 'form_error', 'form_success', self::SR_FLASH_QUERY_VAR, 'sr_error', 'sr_success'],
            $base
        );

        $url = add_query_arg($params, $base);

        return $url . ($anchor !== '' ? $anchor : self::getFormAnchor());
    }

    private static function redirectValidationErrors(array $errors): void
    {
        $params = ['form_errors' => implode(',', $errors)];

        $preserve = ['cf_name', 'cf_email', 'cf_phone', 'cf_message', 'cf_event_type', 'cf_client_type'];
        foreach ($preserve as $key) {
            $raw = self::postString($key);
            if ($raw === '') {
                continue;
            }
            if ($key === 'cf_email') {
                $params[$key] = sanitize_email($raw);
            } elseif ($key === 'cf_phone') {
                $params[$key] = sanitize_text_field(preg_replace('/[^0-9+]/', '', $raw) ?? '');
            } elseif ($key === 'cf_message') {
                $params[$key] = sanitize_textarea_field($raw);
            } elseif ($key === 'cf_event_type') {
                $params[$key] = (int) $raw;
            } else {
                $params[$key] = sanitize_text_field($raw);
            }
        }

        wp_safe_redirect(self::buildRedirectUrl($params));
        exit;
    }

    private static function redirectError(string $error_type): void
    {
        wp_safe_redirect(self::buildRedirectUrl(['form_error' => sanitize_key($error_type)]));
        exit;
    }

    private static function redirectSuccess(): void
    {
        wp_safe_redirect(self::buildRedirectUrl(['form_success' => 1]));
        exit;
    }

    private static function redirectSpecialRequestValidationErrors(array $errors, array $values): void
    {
        $token = wp_generate_password(20, false, false);
        set_transient(
            self::SR_FLASH_PREFIX . $token,
            [
                'errors' => array_values(array_unique(array_map('sanitize_key', $errors))),
                'values' => $values,
            ],
            self::SR_FLASH_TTL
        );

        wp_safe_redirect(
            self::buildRedirectUrl(
                [self::SR_FLASH_QUERY_VAR => $token],
                'sr_redirect',
                self::getSpecialRequestAnchor()
            )
        );
        exit;
    }

    private static function redirectSpecialRequestError(string $error_type): void
    {
        wp_safe_redirect(
            self::buildRedirectUrl(
                ['sr_error' => sanitize_key($error_type)],
                'sr_redirect',
                self::getSpecialRequestAnchor()
            )
        );
        exit;
    }

    private static function redirectSpecialRequestSuccess(): void
    {
        wp_safe_redirect(
            self::buildRedirectUrl(
                ['sr_success' => 1],
                'sr_redirect',
                self::getSpecialRequestAnchor()
            )
        );
        exit;
    }
}
