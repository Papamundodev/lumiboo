<?php

namespace Theme_base;

class Personalisation
{
    public const TEXT_MAX = 50;

    private const DEFAULT_MAX_MB = 10;

    // Field => posted file input + allowed extensions (spec §10.3).
    public const FILE_FIELDS = [
        'logo'    => ['png'],
        'welcome' => ['png'],
        'rear'    => ['png'],
    ];

    private static $uploadFailed = false;

    /** @var array<string, string> field => "WxH" of uploaded files below the recommendation */
    private static $lowRes = [];

    public static function register(): void
    {
        // Before the native order details (woocommerce_order_details_table, priority 10).
        add_action('woocommerce_view_order', [self::class, 'render'], 5, 1);
        add_action('admin_post_lumiboo_save_personalisation', [self::class, 'handleSave']);
        add_filter('acf/load_field/name=lumiboo_template', [self::class, 'templateChoices']);
    }

    // Admin booking dropdown uses the Réglages list, so staff and customers see the same templates.
    public static function templateChoices(array $field): array
    {
        // Leave the field definition untouched in the ACF field-group editor.
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;

        if ($screen instanceof \WP_Screen && $screen->post_type === 'acf-field-group') {
            return $field;
        }

        $choices = [];

        foreach (self::templates() as $template) {
            $choices[$template['key']] = $template['label'];
        }

        if ($choices !== []) {
            $field['choices'] = $choices;
        }

        return $field;
    }

    public static function progressLabels(): array
    {
        return [
            'template' => Account::text('step_template', 'Choix du template'),
            'logo'     => Account::text('step_logo', 'Ajout d’un logo'),
            'text'     => Account::text('step_text', 'Texte personnalisé'),
            'welcome'  => Account::text('step_welcome', 'Écran d’accueil'),
            'rear'     => Account::text('step_rear', 'Plaque arrière'),
            'complete' => Account::text('step_complete', 'Personnalisation complétée'),
        ];
    }

    public static function text(string $key, string $default = ''): string
    {
        if (! function_exists('get_field')) {
            return $default;
        }

        $value = get_field('lumiboo_perso_' . $key, 'option');

        return is_string($value) && trim($value) !== '' ? trim($value) : $default;
    }

    // ACF link (url, title, target) or [] when empty.
    public static function link(string $key): array
    {
        $value = function_exists('get_field') ? get_field('lumiboo_perso_' . $key, 'option') : null;

        return is_array($value) && ! empty($value['url']) ? $value : [];
    }

    public static function image(string $key): int
    {
        return function_exists('get_field') ? (int) (get_field('lumiboo_perso_' . $key, 'option') ?: 0) : 0;
    }

    public static function maxMb(): int
    {
        $max = function_exists('get_field') ? (int) get_field('lumiboo_upload_max_mb', 'option') : 0;

        return $max > 0 ? $max : self::DEFAULT_MAX_MB;
    }

    // ACF limit, capped by the server's upload_max_filesize / post_max_size.
    public static function maxUploadBytes(): int
    {
        return min(self::maxMb() * MB_IN_BYTES, (int) wp_max_upload_size());
    }

    public static function uploadErrorMessage(): string
    {
        $size = (string) size_format(self::maxUploadBytes());
        $tpl  = self::text('upload_error', 'Le fichier n’a pas pu être envoyé. Format PNG uniquement, %s maximum.');

        return AcfTemplate::renderEmptySuffix($tpl, '(PNG, %s max.)', $size);
    }

    public static function templates(): array
    {
        static $cache = null;

        if ($cache !== null) {
            return $cache;
        }

        $cache = [];

        if (! function_exists('get_field')) {
            return $cache;
        }

        $rows = get_field('lumiboo_templates', 'option') ?: [];

        foreach ((array) $rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $key = sanitize_key((string) ($row['key'] ?? ''));

            if ($key === '') {
                continue;
            }

            $image = $row['image'] ?? 0;

            if (is_array($image)) {
                $image = (int) ($image['ID'] ?? $image['id'] ?? 0);
            } else {
                $image = (int) $image;
            }

            $cache[] = [
                'key'   => $key,
                'label' => (string) ($row['label'] ?? $key),
                'image' => $image,
            ];
        }

        return $cache;
    }

    public static function templateKeys(): array
    {
        return array_column(self::templates(), 'key');
    }

    public static function viewOrderUrl(array $dossier): string
    {
        $order_id = (string) ($dossier['order_id'] ?? '');

        if ($order_id === '' || ! ctype_digit($order_id)) {
            return '';
        }

        $url = (string) wc_get_endpoint_url(
            'view-order',
            $order_id,
            wc_get_page_permalink('myaccount')
        );

        $booking_id = (string) ($dossier['id'] ?? '');

        if ($booking_id !== '' && ctype_digit($booking_id)) {
            $url = (string) add_query_arg('booking', $booking_id, $url);
        }

        return $url;
    }

    public static function deadlineNote(array $dossier): string
    {
        $deadline = Deadline::of($dossier);

        if (! $deadline instanceof \DateTimeImmutable) {
            return '';
        }

        $date = wp_date((string) get_option('date_format'), $deadline->getTimestamp());
        $tpl  = Account::text('msg_deadline', 'Jusqu’au %s');

        return AcfTemplate::render($tpl, $date);
    }

    public static function render($order_id): void
    {
        $order_id = (string) $order_id;

        if ($order_id === '' || ! ctype_digit($order_id)) {
            return;
        }

        $bookings = [];

        foreach (Dossier::bookingsForCurrentUser() as $dossier) {
            if ((string) ($dossier['order_id'] ?? '') !== $order_id) {
                continue;
            }

            $bookings[] = $dossier;
        }

        if ($bookings === []) {
            return;
        }

        $requested = isset($_GET['booking'])
            ? sanitize_text_field(wp_unslash((string) $_GET['booking']))
            : '';

        if ($requested !== '' && ctype_digit($requested)) {
            $filtered = array_values(array_filter(
                $bookings,
                static fn(array $dossier): bool => (string) ($dossier['id'] ?? '') === $requested
            ));

            if ($filtered !== []) {
                $bookings = $filtered;
            }
        }

        get_template_part('partials/account/personalisation', null, [
            'bookings' => $bookings,
        ]);
    }

    // Same markup as partials/form-messages.php (.form-messages › .form-success / .form-error).
    public static function renderNotice(): void
    {
        static $printed = false;

        if ($printed) {
            return;
        }

        $flag = isset($_GET['lumiboo_saved'])
            ? sanitize_key(wp_unslash((string) $_GET['lumiboo_saved']))
            : '';

        if ($flag === '') {
            return;
        }

        if ($flag === 'upload_error') {
            $type         = 'error';
            $message_html = self::uploadErrorMessage();
        } else {
            $map = [
                'saved'     => ['success', self::text('saved', 'Personnalisation enregistrée.')],
                'partial'   => ['success', self::text('partial', 'Vos modifications sont enregistrées. Il reste des étapes à compléter.')],
                'locked'    => ['error', self::text('locked_notice', 'Modifications fermées : contactez Lumiboo.')],
                'forbidden' => ['error', self::text('forbidden', 'Cette commande n’est pas accessible depuis votre compte.')],
            ];

            if (! isset($map[$flag])) {
                return;
            }

            [$type, $message] = $map[$flag];
            $message_html     = esc_html($message);
        }

        $printed = true;
        $low_res = $type === 'success' ? self::lowResMessages() : [];
?>
        <div class="form-messages" role="<?= $type === 'success' ? 'status' : 'alert'; ?>">
            <div class="form-<?= esc_attr($type); ?> form-message">
                <div class="form-message-content">
                    <p><?= $message_html; ?></p>
                    <?php foreach ($low_res as $line) : ?>
                        <p><?= $line; ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
<?php
    }

    /**
     * Recommended size per file field: [width, height], or [shortest side] for the logo.
     *
     * @return array<string, int[]>
     */
    public static function recommendedSizes(): array
    {
        $get = static function (string $name) {
            return function_exists('get_field') ? get_field($name, 'option') : null;
        };

        $pair = static function ($value, int $w, int $h): array {
            $value = is_array($value) ? $value : [];

            return [(int) ($value['width'] ?? 0) ?: $w, (int) ($value['height'] ?? 0) ?: $h];
        };

        return [
            'logo'    => [(int) $get('lumiboo_min_logo_px') ?: 500],
            'welcome' => $pair($get('lumiboo_min_welcome'), 1920, 2880),
            'rear'    => $pair($get('lumiboo_min_rear'), 2400, 3840),
        ];
    }

    /** @return string[] */
    private static function lowResMessages(): array
    {
        $raw = isset($_GET['lumiboo_lowres']) ? sanitize_text_field(wp_unslash((string) $_GET['lumiboo_lowres'])) : '';

        if ($raw === '') {
            return [];
        }

        $labels      = self::progressLabels();
        $recommended = self::recommendedSizes();
        $tpl         = self::text('low_res', '%1$s : fichier enregistré, mais sa définition est faible (%2$s px). Nous recommandons %3$s px.');
        $lines       = [];

        foreach (explode(',', $raw) as $pair) {
            [$field, $size] = array_pad(explode(':', $pair, 2), 2, '');

            if (! isset($recommended[$field]) || ! preg_match('/^\d+x\d+$/', $size)) {
                continue;
            }

            $lines[] = AcfTemplate::render(
                $tpl,
                AcfTemplate::translatePlain($labels[$field] ?? $field),
                str_replace('x', ' × ', $size),
                implode(' × ', $recommended[$field])
            );
        }

        return $lines;
    }

    public static function handleSave(): void
    {
        if (! is_user_logged_in()) {
            wp_die('', 403);
        }

        $booking_id = isset($_POST['booking_id'])
            ? sanitize_text_field(wp_unslash((string) $_POST['booking_id']))
            : '';

        if ($booking_id === '' || ! ctype_digit($booking_id)) {
            wp_safe_redirect(wc_get_page_permalink('myaccount'));
            exit;
        }

        check_admin_referer('lumiboo_perso_booking_' . $booking_id);

        $dossier = Dossier::findBookingForCurrentUser($booking_id);

        if ($dossier === null) {
            self::redirect(wc_get_page_permalink('myaccount'), 'forbidden', '');
        }

        if (! empty($dossier['is_locked'])) {
            self::redirect(self::viewOrderUrl($dossier), 'locked', (string) ($dossier['id'] ?? ''));
        }

        self::$uploadFailed = false;
        self::$lowRes       = [];

        if (function_exists('update_field')) {
            self::writeBooking($dossier);
        }

        $fresh = Dossier::findBookingForCurrentUser($booking_id) ?? $dossier;
        $flag  = self::$uploadFailed
            ? 'upload_error'
            : (Progress::ofBooking($fresh)['complete'] ? 'saved' : 'partial');

        self::redirect(self::viewOrderUrl($fresh), $flag, (string) ($fresh['id'] ?? ''));
    }

    private static function checkResolution(string $field, int $attachment_id): void
    {
        $meta = wp_get_attachment_metadata($attachment_id);
        $w    = (int) ($meta['width'] ?? 0);
        $h    = (int) ($meta['height'] ?? 0);

        if ($w <= 0 || $h <= 0) {
            return;
        }

        $min = self::recommendedSizes()[$field] ?? [];
        $low = count($min) === 1
            ? min($w, $h) < $min[0]
            : ($w < ($min[0] ?? 0) || $h < ($min[1] ?? 0));

        if ($low) {
            self::$lowRes[$field] = $w . 'x' . $h;
        }
    }

    // Removes the previous file only if this customer uploaded it for this booking.
    private static function deleteCustomerFile(int $attachment_id, int $booking_id): void
    {
        $attachment = $attachment_id > 0 ? get_post($attachment_id) : null;

        if (
            $attachment instanceof \WP_Post
            && $attachment->post_type === 'attachment'
            && (int) $attachment->post_parent === $booking_id
            && (int) $attachment->post_author === get_current_user_id()
        ) {
            wp_delete_attachment($attachment->ID, true);
        }
    }

    /**
     * Persist one booking's personalisation under yith_booking_{id}.
     *
     * Per field: « Je ne souhaite pas… » ticked → without (value cleared);
     * else a value (new or kept file, non-empty text) → with; else not answered.
     * welcome / rear only for Studio with the option.
     */
    private static function writeBooking(array $dossier): void
    {
        $booking_id = (int) ($dossier['id'] ?? 0);

        if ($booking_id <= 0) {
            return;
        }

        $pid = 'yith_booking_' . $booking_id;

        $template = sanitize_key((string) (self::posted('template') ?? ''));
        if (! in_array($template, self::templateKeys(), true)) {
            $template = (string) ($dossier['template'] ?? '');
        }
        update_field('lumiboo_template', $template, $pid);

        $text_without = self::posted('text_without') !== null;
        $text         = $text_without ? '' : sanitize_text_field((string) (self::posted('text') ?? ''));
        $text         = mb_substr($text, 0, self::TEXT_MAX, 'UTF-8');

        update_field('lumiboo_text', $text, $pid);
        update_field('lumiboo_text_mode', self::mode($text_without, $text !== ''), $pid);

        $fields = ['logo'];

        if ((string) ($dossier['workflow'] ?? '') === Family::STUDIO && ! empty($dossier['has_studio_option'])) {
            $fields[] = 'welcome';
            $fields[] = 'rear';
        }

        foreach ($fields as $field) {
            $existing = (int) ($dossier[$field] ?? 0);
            $without  = self::posted($field . '_without') !== null;
            $file_id  = $without
                ? ''
                : self::resolveFile($field, $existing, self::FILE_FIELDS[$field], $booking_id);

            if ((int) $file_id > 0 && (int) $file_id !== $existing) {
                self::checkResolution($field, (int) $file_id);
            }

            if ($existing > 0 && (int) $file_id !== $existing) {
                self::deleteCustomerFile($existing, $booking_id);
            }

            update_field('lumiboo_' . $field, $file_id, $pid);
            update_field('lumiboo_' . $field . '_mode', self::mode($without, (int) $file_id > 0), $pid);
        }
    }

    private static function mode(bool $without, bool $has_value): string
    {
        if ($without) {
            return Progress::MODE_WITHOUT;
        }

        return $has_value ? Progress::MODE_WITH : Progress::MODE_NOT_ANSWERED;
    }

    private static function posted(string $key)
    {
        if (! array_key_exists($key, $_POST)) {
            return null;
        }

        $value = wp_unslash($_POST[$key]);

        return is_scalar($value) ? (string) $value : null;
    }

    private static function keepFileId($value)
    {
        $id = (int) $value;

        return $id > 0 ? $id : '';
    }

    /**
     * @param string[] $exts
     */
    private static function resolveFile(string $input, $existing, array $exts, int $booking_id)
    {
        $file = $_FILES[$input] ?? null;

        if (! is_array($file) || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return self::keepFileId($existing);
        }

        if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || ! self::fileAllowed($file, $exts)) {
            self::$uploadFailed = true;

            return self::keepFileId($existing);
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $grant = static function (array $caps): array {
            $caps['upload_files'] = true;

            return $caps;
        };

        add_filter('user_has_cap', $grant);
        $id = media_handle_upload($input, $booking_id, [], ['test_form' => false]);
        remove_filter('user_has_cap', $grant);

        if (is_wp_error($id) || (int) $id <= 0) {
            self::$uploadFailed = true;

            return self::keepFileId($existing);
        }

        return (int) $id;
    }

    /**
     * @param string[] $exts
     */
    private static function fileAllowed(array $file, array $exts): bool
    {
        if ((int) ($file['size'] ?? 0) <= 0 || (int) $file['size'] > self::maxUploadBytes()) {
            return false;
        }

        $mimes = array_intersect_key(['png' => 'image/png'], array_flip($exts));

        $checked = wp_check_filetype_and_ext((string) ($file['tmp_name'] ?? ''), (string) ($file['name'] ?? ''), $mimes);
        $ext     = is_string($checked['ext'] ?? null) ? $checked['ext'] : '';

        return $ext !== '' && in_array($ext, $exts, true);
    }

    private static function redirect(string $url, string $flag, string $booking_id = ''): never
    {
        $target = $url !== '' ? $url : (string) wc_get_page_permalink('myaccount');
        $target = add_query_arg('lumiboo_saved', $flag, $target);

        if (self::$lowRes !== []) {
            $pairs = [];

            foreach (self::$lowRes as $field => $size) {
                $pairs[] = $field . ':' . $size;
            }

            $target = add_query_arg('lumiboo_lowres', implode(',', $pairs), $target);
        }

        if ($booking_id !== '' && ctype_digit($booking_id)) {
            $target .= '#lumiboo-booking-' . $booking_id;
        }

        wp_safe_redirect($target);
        exit;
    }
}
