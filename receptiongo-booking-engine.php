<?php
/**
 * Plugin Name:       ReceptionGO Booking Engine
 * Plugin URI:        https://receptiongo.com/docs/sdk/
 * Description:       Take direct bookings on your hotel's website: a search bar, a booking page and book buttons connected to your ReceptionGO account.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            ReceptionGO
 * Author URI:        https://receptiongo.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       receptiongo-booking-engine
 *
 * @package ReceptionGO_Booking_Engine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RECEPTIONGO_BOOKING_VERSION', '1.0.0' );
define( 'RECEPTIONGO_BOOKING_FILE', __FILE__ );
define( 'RECEPTIONGO_BOOKING_OPTION', 'receptiongo_booking_engine' );

require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/widgets.php';

if ( is_admin() ) {
	require_once __DIR__ . '/includes/admin.php';
}
