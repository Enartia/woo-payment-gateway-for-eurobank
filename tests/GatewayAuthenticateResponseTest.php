<?php

use Papaki\Eurobank\WooCommerce\WC_Eurobank_Gateway;
use PHPUnit\Framework\TestCase;

/**
 * WC_Eurobank_Gateway::authenticate_response() for responses signed the way the bank signs them.
 */
final class GatewayAuthenticateResponseTest extends TestCase {
	const MERCHANT_ID  = '0021234567';
	const MERCHANT_KEY = 'test-merchant-key';

	private $gateway;

	protected function setUp(): void {
		Test_Stubs::reset();
		// The constructor reads the WooCommerce settings; authenticate_response() needs only these three values.
		$this->gateway = ( new ReflectionClass( WC_Eurobank_Gateway::class ) )->newInstanceWithoutConstructor();
		$this->set_property( 'eb_PayMerchantId', self::MERCHANT_ID );
		$this->set_property( 'eb_PayMerchantKey', self::MERCHANT_KEY );
		$this->set_property( 'eb_enable_log', 'no' );
	}

	private function set_property( $name, $value ) {
		$property = new ReflectionProperty( WC_Eurobank_Gateway::class, $name );
		if ( PHP_VERSION_ID < 80100 ) {
			$property->setAccessible( true );
		}
		$property->setValue( $this->gateway, $value );
	}

	private function authenticate( array $response ) {
		$method = new ReflectionMethod( WC_Eurobank_Gateway::class, 'authenticate_response' );
		if ( PHP_VERSION_ID < 80100 ) {
			$method->setAccessible( true );
		}
		return $method->invoke( $this->gateway, $response );
	}

	/**
	 * A response for the given order ID. The digest is base64( SHA-256( the fields in
	 * RESPONSE_DIGEST_FIELDS order, then the key ) ), computed here rather than with the plugin's own function.
	 */
	private function signed_response( $order_id, $key = self::MERCHANT_KEY ) {
		$response = array();
		foreach ( WC_Eurobank_Gateway::RESPONSE_DIGEST_FIELDS as $field ) {
			$response[ $field ] = '';
		}
		$response['version']     = '2';
		$response['mid']         = self::MERCHANT_ID;
		$response['orderid']     = $order_id . 'at1764763200';
		$response['status']      = 'CAPTURED';
		$response['orderAmount'] = '10.00';
		$response['currency']    = 'EUR';
		$response['digest']      = base64_encode( hash( 'sha256', implode( '', $response ) . $key, true ) );

		return $response;
	}

	private function order( $payment_method ) {
		$order                 = new WC_Order();
		$order->payment_method = $payment_method;

		return $order;
	}

	public function test_own_order_is_accepted() {
		$order                  = $this->order( 'eurobank_gateway' );
		Test_Stubs::$orders[30] = $order;

		$this->assertSame( $order, $this->authenticate( $this->signed_response( 30 ) ) );
	}

	public function test_wrong_digest_is_rejected() {
		Test_Stubs::$orders[30] = $this->order( 'eurobank_gateway' );

		$this->assertFalse( $this->authenticate( $this->signed_response( 30, 'another-key' ) ) );
	}

	public function test_refund_id_is_rejected() {
		Test_Stubs::$orders[12] = new WC_Order_Refund();

		$this->assertFalse( $this->authenticate( $this->signed_response( 12 ) ) );
	}

	public function test_unknown_id_is_rejected() {
		$this->assertFalse( $this->authenticate( $this->signed_response( 999 ) ) );
	}

	public function test_order_paid_with_another_gateway_is_rejected() {
		Test_Stubs::$orders[20] = $this->order( 'cod' );

		$this->assertFalse( $this->authenticate( $this->signed_response( 20 ) ) );
	}
}
