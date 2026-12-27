<?php
/**
 * Plugin Name: Shan Clicks Core
 * Description: Contact details, packages, price lists, photo galleries, booking form, SEO and security for the Shan Clicks Photography website.
 * Version: 1.1.1
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: shan-clicks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'SC_VER', '1.1.1' );
define( 'SC_DIR', plugin_dir_path( __FILE__ ) );
define( 'SC_URL', plugin_dir_url( __FILE__ ) );
foreach ( array( 'settings', 'content', 'enquiry', 'seo', 'security', 'hidden', 'setup' ) as $sc_file ) {
	require SC_DIR . "inc/$sc_file.php";
}
register_activation_hook( __FILE__, function () {
	sc_register_types();
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'sc_daily' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'sc_daily' );
	}
} );
register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( 'sc_daily' );
	flush_rewrite_rules();
} );
