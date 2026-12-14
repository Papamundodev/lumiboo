<?php

namespace Theme_base;

class Checkout
{
    public function register(): void
    {

        add_filter('woocommerce_cart_needs_shipping_address', '__return_true');
        add_filter('woocommerce_ship_to_different_address_checked', '__return_false');
        add_action('woocommerce_checkout_update_customer', [$this, 'preserveCustomerShipping'], 10, 2);
        add_action('before_woocommerce_pay_form', [$this, 'renderOrderPayHeading']);
        add_action('woocommerce_before_checkout_shipping_form', [$this, 'renderShippingNotice']);
    }

    public function renderShippingNotice(): void
    {
        if (! function_exists('get_field')) {
            return;
        }

        $content = get_field('checkout_form_shipping', wc_get_page_id('checkout') ?: get_queried_object_id());
        if (! $content) {
            return;
        }
?>
        <div class="checkout-form-shipping">
            <div class="content-wysiwyg">
                <?= wpautop($content); ?>
            </div>
        </div>
<?php
    }

    public function preserveCustomerShipping(\WC_Customer $customer, array $data): void
    {
        $id = (int) $customer->get_id();
        if ($id <= 0) {
            return;
        }

        $stored = new \WC_Customer($id);
        $props  = ['first_name', 'last_name', 'company', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country', 'phone'];

        foreach ($props as $prop) {
            $customer->{'set_shipping_' . $prop}($stored->{'get_shipping_' . $prop}('edit'));
        }

        foreach (array_keys($data) as $key) {
            if (! str_starts_with((string) $key, 'shipping_') || is_callable([$customer, 'set_' . $key])) {
                continue;
            }

            $prev = $stored->get_meta($key, true);
            if ($prev === '' || $prev === null) {
                $customer->delete_meta_data($key);
            } else {
                $customer->update_meta_data($key, $prev);
            }
        }
    }

    public function renderOrderPayHeading(): void
    {
        echo '<h1 id="order_review_heading" class="pay-order-heading">' . esc_html__('Pay for order', 'woocommerce') . '</h1>';
    }

    public function enforceSingleProductPerOrder(): void
    {
        add_filter('woocommerce_is_sold_individually', [$this, 'forceSingleQuantity'], 10, 2);
        add_action('woocommerce_add_to_cart', [$this, 'keepLastSelection'], 20);
    }

    public function forceSingleQuantity($sold_individually, $product = null): bool
    {
        return true;
    }

    public function keepLastSelection(string $cart_item_key): void
    {
        if (! function_exists('WC') || ! WC()->cart) {
            return;
        }

        foreach (array_keys(WC()->cart->get_cart()) as $key) {
            if ($key !== $cart_item_key) {
                WC()->cart->remove_cart_item($key);
            }
        }
    }

    public function disableCartPage(): void
    {
        add_filter('lumiboo_cart_page_disabled', '__return_true');
        add_filter('woocommerce_add_to_cart_redirect', [$this, 'redirectToCheckout']);
        add_action('template_redirect', [$this, 'closeCartPage']);
        add_filter('wc_add_to_cart_message_html', '__return_empty_string');
    }

    public static function cartPageIsDisabled(): bool
    {
        return (bool) apply_filters('lumiboo_cart_page_disabled', false);
    }

    public function redirectToCheckout($url): string
    {
        return wc_get_checkout_url();
    }

    public function closeCartPage(): void
    {
        if (! function_exists('is_cart') || ! is_cart() || is_ajax()) {
            return;
        }

        $empty = ! WC()->cart || WC()->cart->is_empty();

        wp_safe_redirect($empty ? $this->productsUrl() : wc_get_checkout_url());
        exit;
    }

    // WC's coupon <form> can't be nested in the checkout form, so render a plain field instead.
    public function moveCouponIntoOrderReview(): void
    {
        remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10);
        add_action('woocommerce_checkout_order_review', [$this, 'renderCouponField'], 15);
        add_action('wp_enqueue_scripts', [$this, 'enqueueCouponScript'], 20);
    }

    public function renderCouponField(): void
    {
        if (! wc_coupons_enabled()) {
            return;
        }
?>
        <div class="lumiboo-coupon" data-lumiboo-coupon>
            <label for="lumiboo_coupon_code" class="screen-reader-text"><?php esc_html_e('Coupon:', 'woocommerce'); ?></label>
            <input type="text" id="lumiboo_coupon_code" class="input-text" placeholder="<?php esc_attr_e('Code promo', 'theme_base'); ?>" autocomplete="off" data-lumiboo-coupon-input />
            <button type="button" class="button" data-lumiboo-coupon-apply><?php esc_html_e('Apply coupon', 'woocommerce'); ?></button>
        </div>
<?php
    }

    public function enqueueCouponScript(): void
    {
        if (! is_checkout() || ! wc_coupons_enabled()) {
            return;
        }

        wp_add_inline_script('wc-checkout', <<<'JS'
jQuery(function ($) {
  function apply() {
    var $box = $('[data-lumiboo-coupon]');
    var $input = $box.find('[data-lumiboo-coupon-input]');
    var code = $input.val().trim();

    $box.find('.coupon-error-notice').remove();
    if (!code || $box.hasClass('processing')) return;

    $box.addClass('processing').block({ message: null, overlayCSS: { background: '#fff', opacity: 0.6 } });

    $.post(wc_checkout_params.wc_ajax_url.toString().replace('%%endpoint%%', 'apply_coupon'), {
      security: wc_checkout_params.apply_coupon_nonce,
      coupon_code: code,
      billing_email: $('form.checkout input[name="billing_email"]').val()
    }).done(function (response) {
      $('.woocommerce-error, .woocommerce-message, .is-error, .is-success').remove();

      if (response.indexOf('woocommerce-error') === -1 && response.indexOf('is-error') === -1) {
        $input.val('');
        $box.before(response);
      } else {
        $('<span>', { class: 'coupon-error-notice', role: 'alert', text: $($.parseHTML(response)).text().trim() }).appendTo($box);
      }

      $(document.body).trigger('applied_coupon_in_checkout', [code]).trigger('update_checkout', { update_shipping_method: false });
    }).always(function () {
      $box.removeClass('processing').unblock();
    });
  }

  $(document.body).on('click', '[data-lumiboo-coupon-apply]', apply);
  $(document.body).on('keydown', '[data-lumiboo-coupon-input]', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      apply();
    }
  });
});
JS);
    }

    public function productsUrl(): string
    {
        $shop = wc_get_page_permalink('shop');

        return (string) apply_filters('lumiboo_products_url', $shop ?: home_url('/'));
    }
}
