<?php
/**
 * Installment and transfer lines under product prices.
 *
 * @package ContadoYCuotas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Appends the lines to the product price HTML.
 */
class Contado_Cuotas_Display {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'woocommerce_get_price_html', array( __CLASS__, 'price_html' ), 20, 2 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	/**
	 * Front-end stylesheet.
	 */
	public static function enqueue() {
		wp_enqueue_style( 'contado-y-cuotas', CONTADO_CUOTAS_URL . 'assets/css/contado-cuotas.css', array(), CONTADO_CUOTAS_VERSION );
	}

	/**
	 * Whether the lines should show for this product here.
	 *
	 * @param WC_Product $product Product.
	 * @return bool
	 */
	private static function should_show( $product ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return false;
		}
		if ( $product->is_type( 'grouped' ) || '' === $product->get_price() ) {
			return false;
		}

		$queried   = get_queried_object_id();
		$is_single = function_exists( 'is_product' ) && is_product() && $queried
			&& ( $product->get_id() === $queried || $product->get_parent_id() === $queried );

		$show = $is_single ? Contado_Cuotas_Prices::is_on( 'show_single' ) : Contado_Cuotas_Prices::is_on( 'show_loop' );

		/**
		 * Filters whether the Contado y Cuotas lines show for a product.
		 *
		 * @param bool       $show      Whether to show.
		 * @param WC_Product $product   Product.
		 * @param bool       $is_single Whether this is the main product of a product page.
		 */
		return (bool) apply_filters( 'contado_cuotas_show_lines', $show, $product, $is_single );
	}

	/**
	 * Price used for the lines, as the store displays it (with or without tax).
	 *
	 * @param WC_Product $product Product.
	 * @return float
	 */
	public static function display_price( $product ) {
		if ( $product->is_type( 'variable' ) ) {
			return (float) $product->get_variation_price( 'min', true );
		}
		return (float) wc_get_price_to_display( $product );
	}

	/**
	 * Filters the price HTML.
	 *
	 * @param string     $html    Price HTML.
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function price_html( $html, $product ) {
		if ( '' === trim( (string) $html ) || ! $product instanceof WC_Product || ! self::should_show( $product ) ) {
			return $html;
		}

		$lines = self::lines( self::display_price( $product ), $product );
		if ( '' === $lines ) {
			return $html;
		}
		return $html . $lines;
	}

	/**
	 * Builds the HTML for both lines.
	 *
	 * @param float           $price   Displayed price.
	 * @param WC_Product|null $product Product.
	 * @return string
	 */
	public static function lines( $price, $product = null ) {
		$out = '';

		$plan = Contado_Cuotas_Prices::installments( $price, $product );
		if ( $plan ) {
			$template = $plan['interest'] > 0 ? Contado_Cuotas_Prices::get( 'installments_text_interest' ) : Contado_Cuotas_Prices::get( 'installments_text' );
			$text     = strtr(
				esc_html( $template ),
				array(
					'{count}'  => esc_html( number_format_i18n( $plan['count'] ) ),
					'{amount}' => wc_price( $plan['amount'] ),
					'{total}'  => wc_price( $plan['total'] ),
				)
			);
			$out     .= '<span class="contado-cuotas-line contado-cuotas-installments">' . $text . '</span>';
		}

		$rate = Contado_Cuotas_Prices::transfer_rate( $product );
		if ( $rate > 0 && $price > 0 ) {
			$text = strtr(
				esc_html( Contado_Cuotas_Prices::get( 'transfer_text' ) ),
				array(
					'{price}'   => wc_price( $price * ( 1 - $rate ) ),
					'{percent}' => esc_html( wc_format_localized_decimal( wc_format_decimal( $rate * 100, 2, true ) ) . '%' ),
				)
			);
			$out .= '<span class="contado-cuotas-line contado-cuotas-transfer">' . $text . '</span>';
		}

		if ( '' === $out ) {
			return '';
		}

		/**
		 * Filters the HTML added under the price.
		 *
		 * @param string          $out     HTML.
		 * @param float           $price   Displayed price.
		 * @param WC_Product|null $product Product.
		 */
		return apply_filters( 'contado_cuotas_lines_html', '<span class="contado-cuotas">' . $out . '</span>', $price, $product );
	}
}
