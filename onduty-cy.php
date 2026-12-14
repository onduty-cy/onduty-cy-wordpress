<?php
/**
 * Plugin Name:       On-duty Pharmacies Cyprus
 * Plugin URI:        https://onduty.cy/en/embed/
 * Description:       Shows today's or tomorrow's on-duty pharmacies in Cyprus, by district, from the Ministry of Health rota. Shortcode, block and widget.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            onduty.cy
 * Author URI:        https://onduty.cy/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       onduty-cy
 * Domain Path:       /languages
 *
 * @package OndutyCy
 */

defined( 'ABSPATH' ) || exit;

define( 'ONDUTY_CY_VERSION', '1.0.0' );
define( 'ONDUTY_CY_FILE', __FILE__ );
define( 'ONDUTY_CY_DIR', plugin_dir_path( __FILE__ ) );
define( 'ONDUTY_CY_URL', plugin_dir_url( __FILE__ ) );

require_once ONDUTY_CY_DIR . 'includes/class-onduty-cy-data.php';
require_once ONDUTY_CY_DIR . 'includes/class-onduty-cy-render.php';
require_once ONDUTY_CY_DIR . 'includes/class-onduty-cy-widget.php';
require_once ONDUTY_CY_DIR . 'includes/class-onduty-cy-settings.php';

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'onduty-cy', false, dirname( plugin_basename( ONDUTY_CY_FILE ) ) . '/languages' );
		wp_register_style( 'onduty-cy', ONDUTY_CY_URL . 'assets/onduty-cy.css', array(), ONDUTY_CY_VERSION );
		wp_style_add_data( 'onduty-cy', 'rtl', 'replace' );
		add_shortcode( 'onduty_cy', array( 'Onduty_Cy_Render', 'shortcode' ) );
		register_block_type( ONDUTY_CY_DIR . 'blocks/pharmacies' );
	}
);

add_action(
	'widgets_init',
	static function () {
		register_widget( 'Onduty_Cy_Widget' );
	}
);

add_action( Onduty_Cy_Data::REFRESH_HOOK, array( 'Onduty_Cy_Data', 'refresh' ) );
Onduty_Cy_Settings::init();

register_deactivation_hook(
	__FILE__,
	static function () {
		wp_clear_scheduled_hook( Onduty_Cy_Data::REFRESH_HOOK );
	}
);
