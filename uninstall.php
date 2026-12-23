<?php
/**
 * Removes the plugin settings on uninstall.
 *
 * @package ContadoYCuotas
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$contado_cuotas_options = array(
	'installments_enabled',
	'installments_count',
	'installments_interest',
	'installments_min',
	'installments_text',
	'installments_text_interest',
	'transfer_enabled',
	'transfer_percent',
	'transfer_gateways',
	'transfer_text',
	'transfer_label',
	'transfer_shipping',
	'show_single',
	'show_loop',
);

foreach ( $contado_cuotas_options as $contado_cuotas_option ) {
	delete_option( 'contado_cuotas_' . $contado_cuotas_option );
}
