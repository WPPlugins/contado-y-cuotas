<?php
/**
 * Settings tab under WooCommerce > Settings.
 *
 * @package ContadoYCuotas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers and renders the "Contado y Cuotas" settings tab.
 */
class Contado_Cuotas_Settings {

	const TAB = 'contado_cuotas';

	/**
	 * Hooks the tab into WooCommerce.
	 */
	public static function init() {
		add_filter( 'woocommerce_settings_tabs_array', array( __CLASS__, 'add_tab' ), 50 );
		add_action( 'woocommerce_settings_tabs_' . self::TAB, array( __CLASS__, 'output' ) );
		add_action( 'woocommerce_update_options_' . self::TAB, array( __CLASS__, 'save' ) );
	}

	/**
	 * Adds the tab.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public static function add_tab( $tabs ) {
		$tabs[ self::TAB ] = __( 'Contado y Cuotas', 'contado-y-cuotas' );
		return $tabs;
	}

	/**
	 * Prints the fields.
	 */
	public static function output() {
		woocommerce_admin_fields( self::fields() );
	}

	/**
	 * Saves the fields.
	 */
	public static function save() {
		woocommerce_update_options( self::fields() );
	}

	/**
	 * Payment gateways available for the transfer price, keyed by id.
	 *
	 * @return array
	 */
	private static function gateway_options() {
		$options  = array();
		$gateways = WC()->payment_gateways() ? WC()->payment_gateways()->payment_gateways() : array();
		foreach ( $gateways as $id => $gateway ) {
			$title          = $gateway->get_method_title() ? $gateway->get_method_title() : $gateway->get_title();
			$options[ $id ] = wp_strip_all_tags( $title );
		}
		return $options;
	}

	/**
	 * Field definitions.
	 *
	 * @return array
	 */
	public static function fields() {
		$d = Contado_Cuotas_Prices::defaults();

		$fields = array(
			array(
				'title' => __( 'Installments', 'contado-y-cuotas' ),
				'type'  => 'title',
				'desc'  => __( 'Shows how much each installment costs under the product price.', 'contado-y-cuotas' ),
				'id'    => 'contado_cuotas_installments_section',
			),
			array(
				'title'   => __( 'Show installments', 'contado-y-cuotas' ),
				'id'      => 'contado_cuotas_installments_enabled',
				'type'    => 'checkbox',
				'default' => $d['installments_enabled'],
			),
			array(
				'title'             => __( 'Number of installments', 'contado-y-cuotas' ),
				'id'                => 'contado_cuotas_installments_count',
				'type'              => 'number',
				'default'           => $d['installments_count'],
				'custom_attributes' => array(
					'min'  => 2,
					'max'  => 48,
					'step' => 1,
				),
			),
			array(
				'title'             => __( 'Interest (%)', 'contado-y-cuotas' ),
				'desc'              => __( 'Total surcharge added to the price when paying in installments. Use 0 for interest-free installments.', 'contado-y-cuotas' ),
				'desc_tip'          => true,
				'id'                => 'contado_cuotas_installments_interest',
				'type'              => 'number',
				'default'           => $d['installments_interest'],
				'custom_attributes' => array(
					'min'  => 0,
					'max'  => 500,
					'step' => '0.01',
				),
			),
			array(
				'title'             => __( 'Minimum installment amount', 'contado-y-cuotas' ),
				'desc'              => __( 'Fewer installments are shown when each one would be smaller than this amount. Use 0 for no minimum.', 'contado-y-cuotas' ),
				'desc_tip'          => true,
				'id'                => 'contado_cuotas_installments_min',
				'type'              => 'number',
				'default'           => $d['installments_min'],
				'custom_attributes' => array(
					'min'  => 0,
					'step' => 'any',
				),
			),
			array(
				'title'    => __( 'Text (interest-free)', 'contado-y-cuotas' ),
				/* translators: Do not translate the placeholders in braces. */
				'desc'     => __( 'Placeholders: {count} number of installments, {amount} installment amount, {total} total.', 'contado-y-cuotas' ),
				'id'       => 'contado_cuotas_installments_text',
				'type'     => 'text',
				'default'  => $d['installments_text'],
				'css'      => 'min-width:350px;',
			),
			array(
				'title'    => __( 'Text (with interest)', 'contado-y-cuotas' ),
				'desc'     => __( 'Used when the interest is above 0. Same placeholders.', 'contado-y-cuotas' ),
				'id'       => 'contado_cuotas_installments_text_interest',
				'type'     => 'text',
				'default'  => $d['installments_text_interest'],
				'css'      => 'min-width:350px;',
			),
			array(
				'type' => 'sectionend',
				'id'   => 'contado_cuotas_installments_section',
			),
			array(
				'title' => __( 'Bank transfer price', 'contado-y-cuotas' ),
				'type'  => 'title',
				'desc'  => __( 'Shows the discounted price under the product price and applies the discount at checkout when the customer picks one of the selected payment methods.', 'contado-y-cuotas' ),
				'id'    => 'contado_cuotas_transfer_section',
			),
			array(
				'title'   => __( 'Enable transfer discount', 'contado-y-cuotas' ),
				'id'      => 'contado_cuotas_transfer_enabled',
				'type'    => 'checkbox',
				'default' => $d['transfer_enabled'],
			),
			array(
				'title'             => __( 'Discount (%)', 'contado-y-cuotas' ),
				'id'                => 'contado_cuotas_transfer_percent',
				'type'              => 'number',
				'default'           => $d['transfer_percent'],
				'custom_attributes' => array(
					'min'  => 0,
					'max'  => 100,
					'step' => '0.01',
				),
			),
			array(
				'title'    => __( 'Payment methods that get the discount', 'contado-y-cuotas' ),
				'desc'     => __( 'Usually "Direct bank transfer". You can add others, such as cash on delivery.', 'contado-y-cuotas' ),
				'desc_tip' => true,
				'id'       => 'contado_cuotas_transfer_gateways',
				'type'     => 'multiselect',
				'class'    => 'wc-enhanced-select',
				'options'  => self::gateway_options(),
				'default'  => $d['transfer_gateways'],
			),
			array(
				'title'   => __( 'Text under the price', 'contado-y-cuotas' ),
				'desc'    => __( 'Placeholders: {price} discounted price, {percent} discount.', 'contado-y-cuotas' ),
				'id'      => 'contado_cuotas_transfer_text',
				'type'    => 'text',
				'default' => $d['transfer_text'],
				'css'     => 'min-width:350px;',
			),
			array(
				'title'   => __( 'Discount label at checkout', 'contado-y-cuotas' ),
				'id'      => 'contado_cuotas_transfer_label',
				'type'    => 'text',
				'default' => $d['transfer_label'],
				'css'     => 'min-width:350px;',
			),
			array(
				'title'   => __( 'Discount shipping too', 'contado-y-cuotas' ),
				'desc'    => __( 'Apply the percentage to the shipping cost as well as the products.', 'contado-y-cuotas' ),
				'id'      => 'contado_cuotas_transfer_shipping',
				'type'    => 'checkbox',
				'default' => $d['transfer_shipping'],
			),
			array(
				'type' => 'sectionend',
				'id'   => 'contado_cuotas_transfer_section',
			),
			array(
				'title' => __( 'Where to show', 'contado-y-cuotas' ),
				'type'  => 'title',
				'id'    => 'contado_cuotas_display_section',
			),
			array(
				'title'         => __( 'Show on', 'contado-y-cuotas' ),
				'desc'          => __( 'Product pages', 'contado-y-cuotas' ),
				'id'            => 'contado_cuotas_show_single',
				'type'          => 'checkbox',
				'default'       => $d['show_single'],
				'checkboxgroup' => 'start',
			),
			array(
				'desc'          => __( 'Shop, category and other product lists', 'contado-y-cuotas' ),
				'id'            => 'contado_cuotas_show_loop',
				'type'          => 'checkbox',
				'default'       => $d['show_loop'],
				'checkboxgroup' => 'end',
			),
			array(
				'type' => 'sectionend',
				'id'   => 'contado_cuotas_display_section',
			),
		);

		/**
		 * Filters the Contado y Cuotas settings fields.
		 *
		 * @param array $fields Settings fields.
		 */
		return apply_filters( 'contado_cuotas_settings_fields', $fields );
	}
}
