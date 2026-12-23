<?php
/**
 * Plugin Name:       Contado y Cuotas – Installment Prices and Bank Transfer Discount for WooCommerce
 * Description:       Shows "6 cuotas sin interés de $X" and the bank transfer price under every product price, and applies the transfer discount automatically in the classic and block checkout.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Contado y Cuotas
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       contado-y-cuotas
 * Domain Path:       /languages
 * WC requires at least: 8.6
 * WC tested up to:   11.3
 *
 * @package ContadoYCuotas
 */

defined( 'ABSPATH' ) || exit;

define( 'CONTADO_CUOTAS_VERSION', '1.0.0' );
define( 'CONTADO_CUOTAS_FILE', __FILE__ );
define( 'CONTADO_CUOTAS_DIR', plugin_dir_path( __FILE__ ) );
define( 'CONTADO_CUOTAS_URL', plugin_dir_url( __FILE__ ) );

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action( 'plugins_loaded', 'contado_cuotas_init' );

/**
 * Boots the plugin once WooCommerce is available.
 */
function contado_cuotas_init() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	require_once CONTADO_CUOTAS_DIR . 'includes/class-contado-cuotas-settings.php';
	require_once CONTADO_CUOTAS_DIR . 'includes/class-contado-cuotas-prices.php';
	require_once CONTADO_CUOTAS_DIR . 'includes/class-contado-cuotas-display.php';
	require_once CONTADO_CUOTAS_DIR . 'includes/class-contado-cuotas-discount.php';

	Contado_Cuotas_Display::init();
	Contado_Cuotas_Discount::init();

	if ( is_admin() ) {
		Contado_Cuotas_Settings::init();
	}

	add_action( 'init', 'contado_cuotas_load_spanish_fallback' );
}

/**
 * Loads the bundled Spanish translation for every Spanish locale (es_AR, es_MX, es_CL...)
 * when no language pack from translate.wordpress.org is installed yet.
 */
function contado_cuotas_load_spanish_fallback() {
	$locale = determine_locale();
	if ( 0 !== strpos( $locale, 'es_' ) || is_textdomain_loaded( 'contado-y-cuotas' ) ) {
		return;
	}
	$pack = WP_LANG_DIR . '/plugins/contado-y-cuotas-' . $locale . '.mo';
	if ( file_exists( $pack ) ) {
		return;
	}
	load_textdomain( 'contado-y-cuotas', CONTADO_CUOTAS_DIR . 'languages/contado-y-cuotas-es.mo', $locale );
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'contado_cuotas_action_links' );

/**
 * Adds a Settings link on the Plugins screen.
 *
 * @param array $links Existing links.
 * @return array
 */
function contado_cuotas_action_links( $links ) {
	$url = admin_url( 'admin.php?page=wc-settings&tab=contado_cuotas' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'contado-y-cuotas' ) . '</a>' );
	return $links;
}
