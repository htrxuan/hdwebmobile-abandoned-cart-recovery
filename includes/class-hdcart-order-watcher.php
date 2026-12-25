<?php

namespace htrxuan\hdcart;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Marks an abandoned cart as recovered once its email places a real order.
 * woocommerce_checkout_order_processed fires only on the classic checkout; the
 * Blocks/Store API checkout fires woocommerce_store_api_checkout_order_processed
 * instead, so both are hooked.
 */
class HDCART_Order_Watcher
{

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
        add_action('woocommerce_checkout_order_processed', array($this, 'maybe_mark_recovered'), 10, 3);
        add_action('woocommerce_store_api_checkout_order_processed', array($this, 'maybe_mark_recovered_from_block_checkout'));
    }

    public function maybe_mark_recovered_from_block_checkout($order)
    {
        if ($order instanceof \WC_Order) {
            $this->maybe_mark_recovered($order->get_id(), array(), $order);
        }
    }

    public function maybe_mark_recovered($order_id, $posted_data, $order)
    {
        if (!$order instanceof \WC_Order) {
            return;
        }
        $email = $order->get_billing_email();

        if (!is_email($email)) {
            return;
        }

        $pending = HDCART_Repository::get_pending_by_email($email);

        foreach ($pending as $cart_row) {
            HDCART_Repository::mark_recovered($cart_row->id, $order_id);
            // Only a cart we actually emailed counts as recovered by the plugin.
            if (!empty($cart_row->email_sent_at) && !get_option('hdcart_first_success')) {
                update_option('hdcart_first_success', time(), false);
            }
            as_unschedule_action('hdcart_send_recovery', array($cart_row->session_key), 'hdcart');
        }
    }
}
