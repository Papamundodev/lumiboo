<?php

namespace Theme_base;

class Woocommerce
{

    private const PRODUCT_COLORS_OPTION = 'lumiboo_product_colors';

    private static array $product_attributes = [];

    private static array $checkout_fields = [];

    private static ?array $product_colors = null;

    public function loadWooCommerceStylesOnlyWhenNeeded(): void
    {
        add_filter('woocommerce_enqueue_styles', function (array $styles): array {
            if (! is_woocommerce() && ! is_cart() && ! is_checkout() && ! is_account_page()) {
                return [];
            }
            if (is_product()) {
                return [];
            }
            return $styles;
        });
    }

    public function setProductHeroImageSize(): void
    {
        add_filter('woocommerce_gallery_image_size', function ($size) {
            return $size === 'woocommerce_single' ? 'product-hero-image' : $size;
        });
    }

    public function loadWcBlocksCssOnlyWhenNeeded(): void
    {
        add_action('wp_enqueue_scripts', function (): void {
            if (! is_woocommerce() && ! is_cart() && ! is_checkout() && ! is_account_page()) {
                wp_dequeue_style('wc-blocks-style');
            }
        }, 100);

        // WooCommerce re-enqueues it on wp_head for block notices, after wp_enqueue_scripts.
        add_action('wp_print_styles', function (): void {
            if (is_product()) {
                wp_dequeue_style('wc-blocks-style');
            }
        }, 100);
    }

    /**
     * WooCommerce, YITH Booking and WAPO assets are not used on the front page,
     * the blog page and the Builder / Landing templates.
     */
    public function dequeueShopAssetsOnContentPages(): void
    {
        add_filter('yith_wapo_enqueue_front_scripts', static function ($load) {
            return $load && ! self::isContentPage();
        });

        $disable_booking_assets = static function (array $assets, string $context): array {
            if ($context !== 'frontend' || ! self::isContentPage()) {
                return $assets;
            }
            foreach ($assets as &$asset) {
                $asset['enqueue'] = false;
                $asset['frontend_enqueue'] = false;
                unset($asset['enqueue_cb'], $asset['frontend_enqueue_cb']);
            }
            return $assets;
        };
        add_filter('yith_wcbk_styles', $disable_booking_assets, 10, 2);
        add_filter('yith_wcbk_scripts', $disable_booking_assets, 10, 2);

        add_action('wp_enqueue_scripts', static function (): void {
            if (! self::isContentPage()) {
                return;
            }
            foreach (['woocommerce', 'wc-add-to-cart', 'wc-js-cookie', 'wc-jquery-blockui'] as $handle) {
                wp_dequeue_script($handle);
            }
            wp_dequeue_style('woocommerce-inline');
        }, 100);

        add_action('wp_print_styles', static function (): void {
            if (self::isContentPage()) {
                wp_dequeue_style('wc-blocks-style');
            }
        }, 100);
    }

    private static function isContentPage(): bool
    {
        return is_front_page()
            || is_home()
            || is_page_template(['page-templates/builder.php', 'page-templates/landing-page.php']);
    }

    public function deferOrderAttributionOnNonCheckout(): void
    {
        add_action('wp_enqueue_scripts', function (): void {
            if (! is_checkout() && ! is_cart()) {
                wp_dequeue_script('wc-order-attribution');
                wp_dequeue_script('sourcebuster-js');
            }
        }, 20);
    }

    public function dequeueDashiconsForVisitors(): void
    {
        add_action('wp_enqueue_scripts', function (): void {
            if (! is_user_logged_in() && ! is_product()) {
                wp_dequeue_style('dashicons');
            }
        }, 100);
    }

    public function fixExpressCheckoutOnClassicCheckout(): void
    {
        add_filter('wcpay_express_checkout_js_params', function (array $params): array {
            if (! is_checkout() || is_wc_endpoint_url('order-received')) {
                return $params;
            }
            $params['has_block'] = false;
            return $params;
        }, 10);
    }

    public function fixPpcpRecaptchaOnClassicCheckout(): void
    {
        add_action('wp_enqueue_scripts', function (): void {
            if (! is_checkout() || is_wc_endpoint_url('order-received')) {
                return;
            }
            $inline = 'if(window.ppcpRecaptchaSettings){window.ppcpRecaptchaSettings.isBlocks=false;}';
            wp_add_inline_script('ppcp-recaptcha-handler', $inline, 'before');
        }, 999);
    }

    public function setLoopShopPerPage(int $per_page = 9): void
    {
        add_filter('loop_shop_per_page', static function () use ($per_page): int {
            return $per_page;
        }, 20);
    }

    public function hideAccountMenuBookings(): void
    {
        $this->hideAccountMenuItem('bookings');
    }

    public function hideOrderRelatedBookings(): void
    {
        add_action('wp', static function (): void {
            if (function_exists('yith_wcbk') && isset(yith_wcbk()->orders)) {
                remove_action(
                    'woocommerce_order_details_after_order_table',
                    [yith_wcbk()->orders, 'show_related_bookings'],
                    10
                );
            }
        });
    }

    public function showOrderItemBookingStartDate(): void
    {
        add_filter('woocommerce_order_item_get_formatted_meta_data', static function (array $formatted_meta, \WC_Order_Item $item): array {
            if (! function_exists('yith_wcbk') || ! function_exists('yith_wcbk_date')) {
                return $formatted_meta;
            }

            $from = 0;
            if (isset(yith_wcbk()->orders) && method_exists(yith_wcbk()->orders, 'get_order_item_booking_id')) {
                $booking_id = (int) yith_wcbk()->orders->get_order_item_booking_id($item);
                $booking    = $booking_id > 0 && function_exists('yith_get_booking') ? yith_get_booking($booking_id) : null;
                if ($booking) {
                    $from = (int) $booking->get_from();
                }
            }

            if ($from <= 0) {
                $data = $item->get_meta('yith_booking_data');
                $from = is_array($data) ? (int) ($data['from'] ?? 0) : 0;
            }

            if ($from > 0) {
                $formatted_meta[] = (object) [
                    'key'           => '',
                    'value'         => '',
                    'display_key'   => __('Date de l’événement', 'theme_base'),
                    'display_value' => yith_wcbk_date($from),
                ];
            }

            return $formatted_meta;
        }, 20, 2);
    }

    public function hideAccountMenuOrders(): void
    {
        $this->hideAccountMenuItem('orders');
    }

    public function hideAccountMenuPaymentMethods(): void
    {
        $this->hideAccountMenuItem('payment-methods');
    }

    public function hideAccountMenuDownloads(): void
    {
        $this->hideAccountMenuItem('downloads');
    }

    // Entries not listed keep their order and stay before `customer-logout`.
    public function orderAccountMenu(array $order): void
    {
        add_filter('woocommerce_account_menu_items', static function (array $items) use ($order): array {
            $sorted = [];

            foreach ($order as $key) {
                if (isset($items[$key]) && $key !== 'customer-logout') {
                    $sorted[$key] = $items[$key];
                }
            }

            foreach ($items as $key => $label) {
                if (! isset($sorted[$key]) && $key !== 'customer-logout') {
                    $sorted[$key] = $label;
                }
            }

            if (isset($items['customer-logout'])) {
                $sorted['customer-logout'] = $items['customer-logout'];
            }

            return $sorted;
        }, 30);
    }

    // Priority 20: YITH Booking adds `bookings` at 10.
    private function hideAccountMenuItem(string $key): void
    {
        add_filter('woocommerce_account_menu_items', static function (array $items) use ($key): array {
            unset($items[$key]);
            return $items;
        }, 20);
    }

    public function registerProductAttribute(array $args): void
    {
        $slug = isset($args['slug']) ? sanitize_title((string) $args['slug']) : '';
        if ($slug === '') {
            return;
        }

        self::$product_attributes[$slug] = wp_parse_args($args, [
            'slug'   => $slug,
            'label'  => '',
            'icon'   => '',
            'prefix' => '',
            'type'   => 'select',
            'create' => false,
        ]);

        if (empty(self::$product_attributes[$slug]['create'])) {
            return;
        }

        add_action('admin_init', static function () use ($slug): void {
            self::maybeCreateAttribute($slug);
        });
    }

    private static function maybeCreateAttribute(string $slug): void
    {
        if (! function_exists('wc_create_attribute') || ! function_exists('wc_attribute_taxonomy_id_by_name')) {
            return;
        }

        if (wc_attribute_taxonomy_id_by_name($slug) > 0) {
            return;
        }

        $config = self::$product_attributes[$slug];

        wc_create_attribute([
            'name'         => $config['label'] !== '' ? $config['label'] : $slug,
            'slug'         => $slug,
            'type'         => $config['type'],
            'order_by'     => 'menu_order',
            'has_archives' => false,
        ]);
    }

    public static function renderAttribute($product, string $slug, bool $echo = true): string
    {
        $config = self::$product_attributes[$slug] ?? null;
        if ($config === null || ! $product instanceof \WC_Product) {
            return '';
        }

        $value = $product->get_attribute($slug);
        if ($value === '') {
            return '';
        }

        $icon = '';
        if (! empty($config['icon'])) {
            $file = pathinfo($config['icon'], PATHINFO_EXTENSION) ? $config['icon'] : $config['icon'] . '.svg';
            $svg  = Base::inline_svg($file);
            $icon = $svg !== '' ? '<div class="svg-container">' . $svg . '</div>' : '';
        }

        $html = sprintf(
            '<div class="product-attribute product-attribute--%1$s">%2$s<p class="product-attribute-value">%3$s%4$s</p></div>',
            esc_attr($slug),
            $icon,
            esc_html((string) $config['prefix']),
            esc_html($value)
        );

        $html = (string) apply_filters('theme_base_product_attribute_html', $html, $slug, $value, $config, $product);

        if ($echo) {
            echo $html;
        }

        return $html;
    }

    public function addCheckoutField(array $args): void
    {
        $id = isset($args['id']) ? sanitize_key((string) $args['id']) : '';
        if ($id === '') {
            return;
        }

        self::$checkout_fields[$id] = wp_parse_args($args, [
            'id'          => $id,
            'section'     => 'order',
            'type'        => 'textarea',
            'label'       => '',
            'placeholder' => '',
            'required'    => false,
            'priority'    => 25,
            'class'       => ['form-row-wide'],
            'meta_key'    => '_' . $id,
            'show_in'     => ['admin', 'customer', 'emails'],
            'emails'      => ['customer_completed_order', 'new_order'],
        ]);

        self::registerCheckoutHooks();
    }

    private static function registerCheckoutHooks(): void
    {
        static $registered = false;
        if ($registered) {
            return;
        }
        $registered = true;

        add_filter('woocommerce_checkout_fields', [self::class, 'injectCheckoutFields']);
        add_action('woocommerce_checkout_create_order', [self::class, 'saveCheckoutFields'], 10, 2);
        add_action('woocommerce_admin_order_data_after_billing_address', [self::class, 'renderAdminCheckoutFields']);
        add_action('woocommerce_order_details_after_order_table', [self::class, 'renderCustomerCheckoutFields']);
        add_action('woocommerce_email_after_order_table', [self::class, 'renderEmailCheckoutFields'], 10, 4);
    }

    public static function injectCheckoutFields(array $fields): array
    {
        foreach (self::$checkout_fields as $field) {
            $fields[$field['section']][$field['id']] = [
                'type'        => $field['type'],
                'label'       => $field['label'],
                'placeholder' => $field['placeholder'],
                'required'    => (bool) $field['required'],
                'class'       => (array) $field['class'],
                'priority'    => (int) $field['priority'],
            ];
        }

        return $fields;
    }

    public static function saveCheckoutFields(\WC_Order $order, array $data): void
    {
        foreach (self::$checkout_fields as $field) {
            $value = isset($data[$field['id']]) ? (string) $data[$field['id']] : '';
            if ($value === '') {
                continue;
            }

            $order->update_meta_data($field['meta_key'], $value);
        }
    }

    public static function renderAdminCheckoutFields(\WC_Order $order): void
    {
        foreach (self::$checkout_fields as $field) {
            $value = (string) $order->get_meta($field['meta_key']);
            if ($value === '' || ! in_array('admin', (array) $field['show_in'], true)) {
                continue;
            }

            echo '<p><strong>' . esc_html($field['label']) . '</strong><br>' . nl2br(esc_html($value)) . '</p>';
        }
    }

    public static function renderCustomerCheckoutFields(\WC_Order $order): void
    {
        foreach (self::$checkout_fields as $field) {
            $value = (string) $order->get_meta($field['meta_key']);
            if ($value === '' || ! in_array('customer', (array) $field['show_in'], true)) {
                continue;
            }

            $heading_id = 'order-field-' . $field['id'];
            printf(
                '<section class="woocommerce-order-custom-field" aria-labelledby="%1$s">'
                    . '<h2 id="%1$s" class="woocommerce-order-details__title">%2$s</h2><p>%3$s</p></section>',
                esc_attr($heading_id),
                esc_html($field['label']),
                nl2br(esc_html($value))
            );
        }
    }

    public static function renderEmailCheckoutFields($order, $sent_to_admin, $plain_text, $email): void
    {
        if (! $order instanceof \WC_Order) {
            return;
        }

        foreach (self::$checkout_fields as $field) {
            if (! in_array('emails', (array) $field['show_in'], true)) {
                continue;
            }

            $allowed = (array) $field['emails'];
            if (! empty($allowed) && (! is_object($email) || ! isset($email->id) || ! in_array($email->id, $allowed, true))) {
                continue;
            }

            $value = (string) $order->get_meta($field['meta_key']);
            if ($value === '') {
                continue;
            }

            if ($plain_text) {
                echo "\n" . wp_strip_all_tags($field['label']) . "\n" . wp_strip_all_tags($value) . "\n";
                continue;
            }

            echo '<h2>' . esc_html($field['label']) . '</h2><p>' . nl2br(esc_html($value)) . '</p>';
        }
    }

    public static function relatedProductsTitle(array $args = []): string
    {
        $title = $args['title'] ?? __('Our other products', 'theme_base');

        return (string) apply_filters('theme_base_related_products_title', $title, $args);
    }

    public function renderBookingProductAcfBlocks(): void
    {
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
        add_action('woocommerce_single_product_summary', [self::class, 'renderBookingIntro'], 6);
        add_action('yith_wapo_after_addons', [self::class, 'renderOptionsDescription']);
        add_action('yith_wapo_after_addons', [self::class, 'renderIncludedText'], 20);
        add_action('yith_wcbk_booking_after_add_to_cart_button', [self::class, 'renderQuoteButton']);
        add_filter('yith_wcbk_printer_print_field_args', [self::class, 'addDatePlaceholder']);
        add_action('wp', static function (): void {
            $formula_id = WapoAddons::id(WapoAddons::FORMULA);

            if ($formula_id > 0) {
                add_filter("yith_wapo_option_{$formula_id}_0_price_html", [self::class, 'renderBasePriceBadge']);
            }
        });
    }

    public static function renderBasePriceBadge(): string
    {
        global $product;

        if (! $product instanceof \WC_Product) {
            return '';
        }

        return '<small class="option-price">' . wc_price((float) $product->get_price()) . '</small>';
    }

    public static function addDatePlaceholder(array $args): array
    {
        $id    = (string) ($args['id'] ?? '');
        $class = (string) ($args['class'] ?? '');

        if (str_ends_with($id, '--formatted') && str_contains($class, 'yith-wcbk-booking-start-date')) {
            $args['custom_attributes'] = 'readonly placeholder="' . esc_attr__('Calendrier', 'theme_base') . '"';
        }

        return $args;
    }

    public static function renderQuoteButton($product = null): void
    {
        if (! function_exists('get_field')) {
            return;
        }

        if (! $product instanceof \WC_Product) {
            global $product;
        }

        if (! $product instanceof \WC_Product) {
            return;
        }

        $button_devis = get_field('button_devis', $product->get_id()) ?? [];
        $quote_note   = get_field('quote_note', $product->get_id());

        if (empty($button_devis['url']) && empty($quote_note)) {
            return;
        }

        $button_class = 'button-background-secondary';
?>
        <div class="lumiboo-quote">
            <?php if (!empty($quote_note)) : ?>
                <div class="lumiboo-quote-note">
                    <p><?= wpautop(wp_kses_post($quote_note)); ?></p>
                </div>
            <?php endif; ?>
            <?php if (!empty($button_devis['url'])) : ?>
                <div class="<?= esc_attr($button_class); ?> lumiboo-quote-btn">
                    <a href="<?= esc_url($button_devis['url']); ?>" class="btn" <?= !empty($button_devis['target']) ? 'target="' . esc_attr($button_devis['target']) . '"' : ''; ?>><?= esc_html($button_devis['title']); ?></a>
                </div>
            <?php endif; ?>
        </div>
<?php
    }

    public static function renderBookingIntro(): void
    {
        if (! function_exists('is_product') || ! is_product() || ! function_exists('get_field')) {
            return;
        }

        $intro = get_field('booking_intro');
        if (! $intro) {
            return;
        }

        echo '<div class="lumiboo-booking-intro">' . wp_kses_post($intro) . '</div>';
    }

    public static function renderOptionsDescription(): void
    {
        if (! function_exists('get_field')) {
            return;
        }

        global $product;
        $product_id = $product instanceof \WC_Product ? $product->get_id() : get_the_ID();

        $desc = get_field('option_description', $product_id);
        if (! $desc) {
            return;
        }

        echo '<div class="lumiboo-options-desc">' . wp_kses_post($desc) . '</div>';
    }

    public static function renderIncludedText(): void
    {
        if (! function_exists('get_field')) {
            return;
        }

        global $product;
        $product_id = $product instanceof \WC_Product ? $product->get_id() : get_the_ID();

        $text = get_field('included_text', $product_id);
        if (! $text) {
            return;
        }

        echo '<div class="lumiboo-included-text">' . wp_kses_post($text) . '</div>';
    }

    public static function getVisibleProductsQuery(int $limit = 10): \WP_Query
    {
        return new \WP_Query([
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
            'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
            'post__not_in'   => array_filter([(int) get_option('yith_wapo_sold_individually_product_id')]),
            'tax_query'      => [
                [
                    'taxonomy' => 'product_visibility',
                    'field'    => 'name',
                    'terms'    => ['exclude-from-catalog'],
                    'operator' => 'NOT IN',
                ],
            ],
        ]);
    }

    public function registerProductColors(): void
    {
        add_action('wp_enqueue_scripts', [self::class, 'enqueueProductColors'], 20);
        add_filter('woocommerce_post_class', [self::class, 'addProductColorPostClass'], 10, 2);

        // Invalidate cached color map whenever a product or its ACF fields change.
        add_action('acf/save_post', [self::class, 'invalidateProductColorsCache'], 20);
        add_action('save_post_product', [self::class, 'invalidateProductColorsCache'], 20);
        add_action('woocommerce_update_product', [self::class, 'invalidateProductColorsCache'], 20);
        add_action('trashed_post', [self::class, 'invalidateProductColorsCache']);
        add_action('untrashed_post', [self::class, 'invalidateProductColorsCache']);
        add_action('before_delete_post', [self::class, 'invalidateProductColorsCache']);
    }

    /**
     * @return array<string, string> Map of sanitized product slug => validated hex color.
     */
    public static function getProductColors(): array
    {
        if (self::$product_colors !== null) {
            return self::$product_colors;
        }

        $cached = get_option(self::PRODUCT_COLORS_OPTION, null);
        if (is_array($cached)) {
            self::$product_colors = $cached;
            return self::$product_colors;
        }

        $products = get_posts([
            'post_type'              => 'product',
            'post_status'            => 'publish',
            'posts_per_page'         => -1,
            'orderby'                => ['menu_order' => 'ASC', 'ID' => 'ASC'],
            'no_found_rows'          => true,
            'update_post_term_cache' => false,
            'update_post_meta_cache' => true,
            'meta_query'             => [
                [
                    'key'     => 'product_color',
                    'value'   => '',
                    'compare' => '!=',
                ],
            ],
        ]);

        $colors = [];

        foreach ($products as $post) {
            if (! $post instanceof \WP_Post) {
                continue;
            }

            $slug  = sanitize_key((string) $post->post_name);
            $color = sanitize_hex_color((string) get_post_meta($post->ID, 'product_color', true));

            if ($slug === '' || ! $color) {
                continue;
            }

            $colors[$slug] = $color;
        }

        update_option(self::PRODUCT_COLORS_OPTION, $colors, true);
        self::$product_colors = $colors;

        return self::$product_colors;
    }

    public static function enqueueProductColors(): void
    {
        $colors = self::getProductColors();
        if ($colors === []) {
            return;
        }

        $vite   = Vite::instance();
        $handle = $vite ? $vite->mainHandle() : '';

        if ($handle === '' || ! wp_style_is($handle, 'enqueued')) {
            return;
        }

        $root_vars = [];
        $scopes    = [];

        foreach ($colors as $slug => $color) {
            $var         = '--product-' . $slug . '-color';
            $root_vars[] = $var . ':' . $color . ';';
            $scopes[]    = '.product-color--' . $slug . '{--product-color:var(' . $var . ');}';
        }

        $css = ':root{' . implode('', $root_vars) . '}' . implode('', $scopes);

        wp_add_inline_style($handle, $css);
    }

    public static function productColorClass($product): string
    {
        $slug = '';

        if ($product instanceof \WC_Product) {
            $slug = $product->get_slug();
        } elseif ($product instanceof \WP_Post) {
            $slug = $product->post_name;
        } elseif (is_int($product) && $product > 0) {
            $slug = (string) get_post_field('post_name', $product);
        }

        $slug = sanitize_key($slug);
        if ($slug === '') {
            return '';
        }

        $colors = self::getProductColors();
        if (! isset($colors[$slug])) {
            return '';
        }

        return 'product-color--' . $slug;
    }

    public static function addProductColorPostClass(array $classes, $product): array
    {
        $color_class = self::productColorClass($product);
        if ($color_class !== '') {
            $classes[] = $color_class;
        }

        return $classes;
    }

    public static function invalidateProductColorsCache($post_id = 0): void
    {
        if (! is_numeric($post_id)) {
            return;
        }

        $id = (int) $post_id;
        if ($id <= 0 || wp_is_post_revision($id) || wp_is_post_autosave($id)) {
            return;
        }

        if (get_post_type($id) !== 'product') {
            return;
        }

        delete_option(self::PRODUCT_COLORS_OPTION);
        self::$product_colors = null;
    }
}
