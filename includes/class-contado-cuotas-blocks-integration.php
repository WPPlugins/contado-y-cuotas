<?php
/**
 * Block checkout integration.
 *
 * @package ContadoYCuotas
 */

defined( 'ABSPATH' ) || exit;

use Automattic\WooCommerce\Blocks\Integrations\IntegrationInterface;

/**
 * Loads the script that tells the server which payment method is selected.
 */
class Contado_Cuotas_Blocks_Integration implements IntegrationInterface {

	/**
	 * Integration name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'contado-y-cuotas';
	}

	/**
	 * Registers the script.
	 */
	public function initialize() {
		wp_register_script(
			'contado-cuotas-checkout-blocks',
			CONTADO_CUOTAS_URL . 'assets/js/checkout-blocks.js',
			array( 'wc-blocks-checkout', 'wp-data' ),
			CONTADO_CUOTAS_VERSION,
			true
		);
	}

	/**
	 * Front-end script handles.
	 *
	 * @return string[]
	 */
	public function get_script_handles() {
		return Contado_Cuotas_Prices::transfer_rate() > 0 ? array( 'contado-cuotas-checkout-blocks' ) : array();
	}

	/**
	 * Editor script handles.
	 *
	 * @return string[]
	 */
	public function get_editor_script_handles() {
		return array();
	}

	/**
	 * Data passed to the script.
	 *
	 * @return array
	 */
	public function get_script_data() {
		return array();
	}
}
