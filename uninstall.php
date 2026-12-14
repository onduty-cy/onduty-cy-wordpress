<?php
/**
 * Removes everything the plugin stored.
 *
 * @package OndutyCy
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'onduty_cy_settings' );
delete_option( 'onduty_cy_last_good' );
delete_transient( 'onduty_cy_days' );
delete_option( 'widget_onduty_cy' );
wp_clear_scheduled_hook( 'onduty_cy_refresh' );
