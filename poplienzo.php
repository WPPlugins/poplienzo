<?php
/**
 * Plugin Name:       Poplienzo – Homepage Image Popup
 * Description:       Display a scheduled image popup on your homepage, posts page, and one optional page on your site.
 * Version:           1.0.3
 * Requires at least: 5.3
 * Requires PHP:      7.4
 * Author:            Fernando Pinilla
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       poplienzo
 * Domain Path:       /languages
 *
 * @package Poplienzo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'POPLIENZO_VERSION', '1.0.3' );
define( 'POPLIENZO_URL', plugin_dir_url( __FILE__ ) );

/**
 * Copy the original Portada Pop settings once per site.
 */
function poplienzo_migrate_settings() {
	if ( get_option( 'poplienzo_legacy_settings_imported' ) ) {
		return;
	}

	$settings = array( 'enabled', 'image_id', 'link', 'autoclose', 'autoclose_seconds', 'extra_url', 'date_range' );
	foreach ( $settings as $setting ) {
		$legacy_value = get_option( 'portada_pop_' . $setting, null );
		$new_option   = 'poplienzo_' . $setting;
		if ( null !== $legacy_value && null === get_option( $new_option, null ) ) {
			if ( ! add_option( $new_option, $legacy_value ) && null === get_option( $new_option, null ) ) {
				return;
			}
		}
	}
	add_option( 'poplienzo_legacy_settings_imported', true );
}

add_action(
	'plugins_loaded',
	static function () {
		if ( defined( 'PORTADA_POP_VERSION' ) ) {
			add_action(
				'admin_notices',
				static function () {
					if ( current_user_can( 'activate_plugins' ) ) {
						echo '<div class="notice notice-warning"><p>' . esc_html__( 'Deactivate Portada Pop to let Poplienzo copy its settings and display the popup.', 'poplienzo' ) . '</p></div>';
					}
				}
			);
			return;
		}

		require_once __DIR__ . '/includes/admin.php';
		require_once __DIR__ . '/includes/frontend.php';
		add_action( 'init', 'poplienzo_migrate_settings' );
	}
);

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'poplienzo', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
);
