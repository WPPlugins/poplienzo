<?php
/**
 * Se ejecuta al desinstalar el plugin.
 *
 * Elimina todas las opciones registradas por el plugin.
 *
 * @package Poplienzo
 */

// Salir si se llama directamente.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Eliminar todas las opciones del plugin.
delete_option( 'poplienzo_enabled' );
delete_option( 'poplienzo_image_id' );
delete_option( 'poplienzo_link' );
delete_option( 'poplienzo_autoclose' );
delete_option( 'poplienzo_autoclose_seconds' );
delete_option( 'poplienzo_extra_url' );
delete_option( 'poplienzo_date_range' );
delete_option( 'poplienzo_legacy_settings_imported' );
