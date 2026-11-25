<?php
/**
 * Plugin Name: Feedback Core
 * Description: Safe starter plugin for Feedback site features.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Feedback
 * License: GPL-2.0-or-later
 * Text Domain: feedback-core
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FEEDBACK_CORE_VERSION', '1.0.0' );

function feedback_core_loaded() {
	load_plugin_textdomain( 'feedback-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'feedback_core_loaded' );
