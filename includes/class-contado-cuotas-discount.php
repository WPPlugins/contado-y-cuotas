<?php
/**
 * Bank transfer discount at checkout, for the classic and the block checkout.
 *
 * @package ContadoYCuotas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds the discount as a negative fee when the chosen payment method qualifies.
 */
class Contado_Cuotas_Discount {

	const FEE_ID = 'contado-cuotas-transfer-discount';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'woocommerce_cart_calculate_fees', array( __CLASS__, 'add_fee' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_classic' ) );
		add_action( 'woocommerce_checkout_create_order_fee_item', array( __CLASS__, 'tag_order_fee' ), 10, 3 );

		add_action( 'woocommerce_blocks_loaded', array( __CLASS__, 'register_store_api_callback' ) );
		add_action( 'woocommerce_blocks_checkout_block_registration', array( __CLASS__, 'register_block_integration' ) );
		add_action( 'woocommerce_store_api_checkout_update_customer_from_request', array( __CLASS__, 'sync_payment_method_from_request' ), 10, 2 );
	}

	/**
	 * Whether a payment method gets the discount.
	 *
	 * @param string $method Payment method id.
	 * @return bool
	 */
	public static function qualifies( $method ) {
		return '' !== (string) $method && in_array( (string) $method, Contado_Cuotas_Prices::transfer_gateways(), true );
	}

	/**
	 * Adds the discount to the cart.
	 *
	 * @param WC_Cart $cart Cart.
	 */
	public static function add_fee( $cart ) {
		if ( ! WC()->session || ( is_admin() && ! wp_doing_ajax() ) ) {
			return;
		}

		$rate = Contado_Cuotas_Prices::transfer_rate();
		if ( $rate <= 0 || ! self::qualifies( WC()->session->get( 'chosen_payment_method' ) ) ) {
			return;
		}

		$base = (float) $cart->get_subtotal() - (float) $cart->get_discount_total();
		if ( Contado_Cuotas_Prices::is_on( 'transfer_shipping' ) ) {
			$base += (float) $cart->get_shipping_total();
		}

		/**
		 * Filters the amount the transfer discount applies to, before tax.
		 *
		 * @param float   $base Amount.
		 * @param WC_Cart $cart Cart.
		 */
		$base = (float) apply_filters( 'contado_cuotas_transfer_discount_base', $base, $cart );

		$amount = round( $base * $rate, wc_get_price_decimals() );
		if ( $amount <= 0 ) {
			return;
		}

		$cart->fees_api()->add_fee(
			array(
				'id'        => self::FEE_ID,
				'name'      => Contado_Cuotas_Prices::get( 'transfer_label' ),
				'amount'    => -1 * $amount,
				'taxable'   => wc_tax_enabled(),
				'tax_class' => '',
			)
		);
	}

	/**
	 * Marks the order fee line so it can be recognised later.
	 *
	 * @param WC_Order_Item_Fee $item    Fee item.
	 * @param string            $fee_key Fee key.
	 * @param object            $fee     Cart fee.
	 */
	public static function tag_order_fee( $item, $fee_key, $fee ) {
		if ( isset( $fee->id ) && self::FEE_ID === $fee->id ) {
			$item->add_meta_data( '_contado_cuotas_transfer_discount', 'yes', true );
		}
	}

	/**
	 * Classic checkout: recalculate totals when the payment method changes.
	 */
	public static function enqueue_classic() {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || Contado_Cuotas_Prices::transfer_rate() <= 0 ) {
			return;
		}
		wp_enqueue_script( 'contado-cuotas-checkout', CONTADO_CUOTAS_URL . 'assets/js/checkout-classic.js', array( 'jquery' ), CONTADO_CUOTAS_VERSION, true );
	}

	/**
	 * Block checkout: the script posts the chosen payment method to this callback, then
	 * the Store API recalculates the cart totals.
	 */
	public static function register_store_api_callback() {
		if ( ! function_exists( 'woocommerce_store_api_register_update_callback' ) ) {
			return;
		}
		woocommerce_store_api_register_update_callback(
			array(
				'namespace' => 'contado-y-cuotas',
				'callback'  => array( __CLASS__, 'store_api_update' ),
			)
		);
	}

	/**
	 * Saves the payment method sent by the block checkout.
	 *
	 * @param array $data Data from the client.
	 */
	public static function store_api_update( $data ) {
		if ( ! WC()->session || ! isset( $data['payment_method'] ) ) {
			return;
		}
		$method    = sanitize_text_field( wp_unslash( (string) $data['payment_method'] ) );
		$available = array_keys( WC()->payment_gateways()->get_available_payment_gateways() );
		if ( in_array( $method, $available, true ) ) {
			WC()->session->set( 'chosen_payment_method', $method );
		}
	}

	/**
	 * Block checkout: when the order is placed, use the payment method from the request so
	 * the totals always match it, even if the browser script did not run.
	 *
	 * @param WC_Customer     $customer Customer.
	 * @param WP_REST_Request $request  Request.
	 */
	public static function sync_payment_method_from_request( $customer, $request ) {
		if ( ! WC()->session || empty( $request['payment_method'] ) ) {
			return;
		}
		self::store_api_update( array( 'payment_method' => (string) $request['payment_method'] ) );
	}

	/**
	 * Registers the block checkout script.
	 *
	 * @param object $registry Integration registry.
	 */
	public static function register_block_integration( $registry ) {
		require_once CONTADO_CUOTAS_DIR . 'includes/class-contado-cuotas-blocks-integration.php';
		$registry->register( new Contado_Cuotas_Blocks_Integration() );
	}
}
