<?php

namespace htrxuan\hdcart;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * The link in the reminder email: puts the saved cart back, on any device.
 */
class HDCART_Restore
{

    const LINK_DAYS = 30;

    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('template_redirect', array($this, 'maybe_restore'), 5);
    }

    public static function url($cart_row)
    {
        return add_query_arg(
            array(
                'hdcart_restore' => (int) $cart_row->id,
                'hdcart_key'     => self::key($cart_row),
            ),
            wc_get_checkout_url()
        );
    }

    private static function key($cart_row)
    {
        return wp_hash('hdcart-restore|' . (int) $cart_row->id . '|' . $cart_row->email);
    }

    public function maybe_restore()
    {
        // The signed key, not a nonce, authorises this: the link is opened from an email.
        // phpcs:disable WordPress.Security.NonceVerification.Recommended
        if (!isset($_GET['hdcart_restore'], $_GET['hdcart_key']) || !function_exists('WC') || !WC()->cart) {
            return;
        }
        $id  = absint(wp_unslash($_GET['hdcart_restore']));
        $key = sanitize_text_field(wp_unslash($_GET['hdcart_key']));
        // phpcs:enable WordPress.Security.NonceVerification.Recommended

        $row = HDCART_Repository::get_by_id($id);
        $age = $row ? strtotime(current_time('mysql')) - strtotime($row->captured_at) : 0;

        // A cart the shopper still has is left alone.
        if ($row && hash_equals(self::key($row), $key) && 'recovered' !== $row->status && $age < self::LINK_DAYS * DAY_IN_SECONDS && WC()->cart->is_empty()) {
            $this->restore($row);
        }

        wp_safe_redirect(wc_get_checkout_url());
        exit;
    }

    private function restore($row)
    {
        $items = json_decode($row->cart_contents, true);
        if (!is_array($items)) {
            return;
        }

        WC()->session->set_customer_session_cookie(true);

        $missing = false;
        foreach ($items as $item) {
            try {
                $added = WC()->cart->add_to_cart(
                    absint($item['product_id']),
                    max(1, (int) $item['qty']),
                    absint($item['variation_id']),
                    isset($item['variation']) ? (array) $item['variation'] : array(),
                    isset($item['data']) ? (array) $item['data'] : array()
                );
            } catch (\Exception $e) {
                $added = false;
            }
            $missing = $missing || !$added;
        }

        if ($missing) {
            wc_add_notice(__('Some items from your saved cart are no longer available.', 'hdwebmobile-abandoned-cart-recovery'), 'notice');
        }

        if (!WC()->cart->is_empty()) {
            HDCART_Repository::move_to_session($row->id, WC()->session->get_customer_id());
        }
    }
}
