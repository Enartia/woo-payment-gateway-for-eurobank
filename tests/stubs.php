<?php
/**
 * Stand-ins for the WordPress and WooCommerce code that Application::eurobank_message() and
 * WC_Eurobank_Gateway::authenticate_response() call.
 * The class tree follows WooCommerce: get_payment_method() exists only on WC_Order.
 */

/**
 * Parent of the gateway class. The tests skip the gateway constructor, so nothing of it is needed.
 */
class WC_Payment_Gateway {
}

/**
 * A deletion takes effect only in save_meta_data(), the way WooCommerce writes it to the database.
 * The tests reuse one object across visits, so a deletion that is never saved shows up again.
 */
class WC_Data {
	public $meta            = array();
	public $pending_deletes = array();
	public $deleted_meta    = array();

	public function get_meta( $key = '', $single = true, $context = 'view' ) {
		return isset( $this->meta[ $key ] ) ? $this->meta[ $key ] : '';
	}

	public function delete_meta_data( $key ) {
		$this->pending_deletes[] = $key;
	}

	public function save_meta_data() {
		foreach ( $this->pending_deletes as $key ) {
			unset( $this->meta[ $key ] );
			$this->deleted_meta[] = $key;
		}
		$this->pending_deletes = array();
	}
}

abstract class WC_Abstract_Order extends WC_Data {
}

class WC_Order extends WC_Abstract_Order {
	public $payment_method = '';

	public function get_payment_method( $context = 'view' ) {
		return $this->payment_method;
	}
}

class WC_Order_Refund extends WC_Abstract_Order {
}

final class Test_Stubs {
	public static $is_order_received_page;
	public static $query_vars;
	public static $orders;
	public static $notices;

	public static function reset() {
		self::$is_order_received_page = true;
		self::$query_vars             = array();
		self::$orders                 = array();
		self::$notices                = array();
	}
}

function is_order_received_page() {
	return Test_Stubs::$is_order_received_page;
}

function get_query_var( $query_var, $default_value = '' ) {
	return isset( Test_Stubs::$query_vars[ $query_var ] ) ? Test_Stubs::$query_vars[ $query_var ] : $default_value;
}

function absint( $maybeint ) {
	return abs( (int) $maybeint );
}

function wc_get_order( $the_order = false ) {
	return isset( Test_Stubs::$orders[ $the_order ] ) ? Test_Stubs::$orders[ $the_order ] : false;
}

function wc_add_notice( $message, $notice_type = 'success' ) {
	Test_Stubs::$notices[] = array( $message, $notice_type );
}
