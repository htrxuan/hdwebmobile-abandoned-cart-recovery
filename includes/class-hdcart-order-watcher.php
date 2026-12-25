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

        // The same shopper can have several open rows (two devices); one order is one recovery.
        // Keep the row that was reminded, else the newest.
        usort($pending, static function ($a, $b) {
            return array((string) $b->email_sent_at, (int) $b->id) <=> array((string) $a->email_sent_at, (int) $a->id);
        });

        foreach ($pending as $index => $cart_row) {
            as_unschedule_action('hdcart_send_recovery', array($cart_row->session_key), 'hdcart');
            if ($index > 0) {
                // A duplicate nobody was emailed about is dropped; a reminded one stays in the history.
                if (empty($cart_row->email_sent_at)) {
                    HDCART_Repository::delete($cart_row->id);
                } else {
                    HDCART_Repository::update_snapshot($cart_row->id, array(), 0, 'emptied');
                }
                continue;
            }
            HDCART_Repository::mark_recovered($cart_row->id, $order_id);
            // Only a cart we actually emailed counts as recovered by the plugin.
            if (!empty($cart_row->email_sent_at) && !get_option('hdcart_first_success')) {
                update_option('hdcart_first_success', time(), false);
            }
        }
    }
}
