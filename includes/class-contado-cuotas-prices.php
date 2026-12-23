<?php
/**
 * Settings access and price math shared by the display and the checkout.
 *
 * @package ContadoYCuotas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads the settings and computes installment and transfer amounts.
 */
class Contado_Cuotas_Prices {

	/**
	 * Default values. Texts are translated, so a Spanish store gets Spanish defaults.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'installments_enabled'       => 'yes',
			'installments_count'         => 6,
			'installments_interest'      => 0,
			'installments_min'           => 0,
			/* translators: Keep {count} and {amount}. Shown under the price, e.g. "6 interest-free installments of $1,000". */
			'installments_text'          => __( '{count} interest-free installments of {amount}', 'contado-y-cuotas' ),
			/* translators: Keep {count} and {amount}. */
			'installments_text_interest' => __( '{count} installments of {amount}', 'contado-y-cuotas' ),
			'transfer_enabled'           => 'yes',
			'transfer_percent'           => 10,
			'transfer_gateways'          => array( 'bacs' ),
			/* translators: Keep {price}. Shown under the price, e.g. "$9,000 with bank transfer". */
			'transfer_text'              => __( '{price} with bank transfer', 'contado-y-cuotas' ),
			'transfer_label'             => __( 'Bank transfer discount', 'contado-y-cuotas' ),
			'transfer_shipping'          => 'no',
			'show_single'                => 'yes',
			'show_loop'                  => 'yes',
		);
	}

	/**
	 * Returns one setting, falling back to its default.
	 *
	 * @param string $key Setting key without the prefix.
	 * @return mixed
	 */
	public static function get( $key ) {
		$defaults = self::defaults();
		$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
		$value    = get_option( 'contado_cuotas_' . $key, $default );
		if ( is_string( $default ) && '' === $value && in_array( $key, array( 'installments_text', 'installments_text_interest', 'transfer_text', 'transfer_label' ), true ) ) {
			$value = $default;
		}
		return $value;
	}

	/**
	 * Whether a yes/no setting is on.
	 *
	 * @param string $key Setting key.
	 * @return bool
	 */
	public static function is_on( $key ) {
		return 'yes' === self::get( $key );
	}

	/**
	 * Transfer discount as a fraction (0.1 for 10%), or 0 when off.
	 *
	 * @param WC_Product|null $product Product, when computing a product price.
	 * @return float
	 */
	public static function transfer_rate( $product = null ) {
		if ( ! self::is_on( 'transfer_enabled' ) ) {
			return 0.0;
		}
		$percent = min( 100, max( 0, (float) self::get( 'transfer_percent' ) ) );

		/**
		 * Filters the transfer discount percentage.
		 *
		 * @param float           $percent Discount percentage, 0 to 100.
		 * @param WC_Product|null $product Product being priced, or null for the cart.
		 */
		$percent = (float) apply_filters( 'contado_cuotas_transfer_percent', $percent, $product );

		return min( 100, max( 0, $percent ) ) / 100;
	}

	/**
	 * Payment method ids that get the transfer discount.
	 *
	 * @return string[]
	 */
	public static function transfer_gateways() {
		$gateways = self::get( 'transfer_gateways' );
		$gateways = is_array( $gateways ) ? array_map( 'strval', $gateways ) : array();

		/**
		 * Filters the payment method ids that get the transfer discount.
		 *
		 * @param string[] $gateways Gateway ids.
		 */
		return (array) apply_filters( 'contado_cuotas_transfer_gateways', $gateways );
	}

	/**
	 * Installment plan for a price: number of installments, amount of each and total.
	 *
	 * @param float           $price   Price as displayed.
	 * @param WC_Product|null $product Product.
	 * @return array|null Null when no installments should be shown.
	 */
	public static function installments( $price, $product = null ) {
		$price = (float) $price;
		if ( ! self::is_on( 'installments_enabled' ) || $price <= 0 ) {
			return null;
		}

		$count    = max( 2, min( 48, absint( self::get( 'installments_count' ) ) ) );
		$interest = max( 0, (float) self::get( 'installments_interest' ) );
		$total    = $price * ( 1 + $interest / 100 );
		$minimum  = max( 0, (float) self::get( 'installments_min' ) );

		if ( $minimum > 0 ) {
			$count = min( $count, (int) floor( $total / $minimum ) );
		}

		$plan = array(
			'count'    => $count,
			'amount'   => $count > 0 ? $total / $count : 0,
			'total'    => $total,
			'interest' => $interest,
		);

		/**
		 * Filters the installment plan shown for a price.
		 *
		 * @param array           $plan    count, amount, total, interest.
		 * @param float           $price   Price as displayed.
		 * @param WC_Product|null $product Product.
		 */
		$plan = apply_filters( 'contado_cuotas_installment_plan', $plan, $price, $product );

		if ( empty( $plan ) || (int) $plan['count'] < 2 ) {
			return null;
		}
		return $plan;
	}
}
