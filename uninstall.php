<?php
/**
 * Removes the local widget settings when WordPress deletes the plugin.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'webspeaker_widget' );
