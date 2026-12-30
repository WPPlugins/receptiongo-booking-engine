<?php
/**
 * Removes the plugin's only option.
 *
 * @package ReceptionGO_Booking_Engine
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'receptiongo_booking_engine' );
