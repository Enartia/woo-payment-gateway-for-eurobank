<?php

use Papaki\Eurobank\WooCommerce\Application;
use PHPUnit\Framework\TestCase;

/**
 * Application::eurobank_message() on the order-received page.
 */
final class ApplicationOrderReceivedTest extends TestCase {
	private $application;

	protected function setUp(): void {
		Test_Stubs::reset();
		// The constructor runs the installer and registers hooks; the handler needs neither.
		$this->application = ( new ReflectionClass( Application::class ) )->newInstanceWithoutConstructor();
	}

	private function visit( $order_id ) {
		Test_Stubs::$query_vars['order-received'] = (string) $order_id;
		$this->application->eurobank_message();
	}

	private function stored_message() {
		return array(
			'message'      => 'Payment failed',
			'message_type' => 'error',
		);
	}

	public function test_refund_id_shows_no_notice_and_keeps_the_meta() {
		$refund                            = new WC_Order_Refund();
		$refund->meta['_eurobank_message'] = $this->stored_message();
		Test_Stubs::$orders[12]            = $refund;

		$this->visit( 12 );

		$this->assertSame( array(), Test_Stubs::$notices );
		$this->assertSame( array(), $refund->deleted_meta );
	}

	public function test_unknown_id_shows_no_notice() {
		$this->visit( 999 );

		$this->assertSame( array(), Test_Stubs::$notices );
	}

	public function test_order_paid_with_another_gateway_shows_no_notice() {
		$order                            = new WC_Order();
		$order->payment_method            = 'cod';
		$order->meta['_eurobank_message'] = $this->stored_message();
		Test_Stubs::$orders[20]           = $order;

		$this->visit( 20 );

		$this->assertSame( array(), Test_Stubs::$notices );
		$this->assertSame( array(), $order->deleted_meta );
	}

	public function test_own_order_shows_the_stored_message_once_and_deletes_it() {
		$order                            = new WC_Order();
		$order->payment_method            = 'eurobank_gateway';
		$order->meta['_eurobank_message'] = $this->stored_message();
		Test_Stubs::$orders[30]           = $order;

		$this->visit( 30 );
		$this->visit( 30 );

		$this->assertSame( array( array( 'Payment failed', 'error' ) ), Test_Stubs::$notices );
		$this->assertSame( array( '_eurobank_message' ), $order->deleted_meta );
	}

	public function test_other_pages_are_ignored() {
		Test_Stubs::$is_order_received_page = false;
		$order                              = new WC_Order();
		$order->payment_method              = 'eurobank_gateway';
		$order->meta['_eurobank_message']   = $this->stored_message();
		Test_Stubs::$orders[40]             = $order;

		$this->visit( 40 );

		$this->assertSame( array(), Test_Stubs::$notices );
	}
}
