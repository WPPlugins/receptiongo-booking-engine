<?php
/**
 * Settings → ReceptionGO Booking.
 *
 * @package ReceptionGO_Booking_Engine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'receptiongo_booking_admin_menu' );
add_action( 'admin_init', 'receptiongo_booking_admin_init' );
add_action( 'admin_enqueue_scripts', 'receptiongo_booking_admin_assets' );
add_filter( 'plugin_action_links_' . plugin_basename( RECEPTIONGO_BOOKING_FILE ), 'receptiongo_booking_action_links' );

/**
 * Adds the settings page.
 */
function receptiongo_booking_admin_menu() {
	add_options_page(
		__( 'ReceptionGO Booking', 'receptiongo-booking-engine' ),
		__( 'ReceptionGO Booking', 'receptiongo-booking-engine' ),
		'manage_options',
		'receptiongo-booking-engine',
		'receptiongo_booking_admin_page'
	);
}

/**
 * Registers the option.
 */
function receptiongo_booking_admin_init() {
	register_setting(
		'receptiongo_booking_engine',
		RECEPTIONGO_BOOKING_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'receptiongo_booking_sanitize',
			'default'           => array(),
		)
	);
}

/**
 * A Settings link in the plugins list.
 *
 * @param string[] $links Links of the plugin's row.
 * @return string[]
 */
function receptiongo_booking_action_links( $links ) {
	array_unshift(
		$links,
		'<a href="' . esc_url( admin_url( 'options-general.php?page=receptiongo-booking-engine' ) ) . '">' . esc_html__( 'Settings', 'receptiongo-booking-engine' ) . '</a>'
	);

	return $links;
}

/**
 * Scheme, host and port of an address: what ReceptionGO lists as a website.
 *
 * @param string $url Address.
 * @return string
 */
function receptiongo_booking_origin( $url ) {
	$parts = wp_parse_url( $url );
	if ( empty( $parts['scheme'] ) || empty( $parts['host'] ) ) {
		return '';
	}

	return strtolower( $parts['scheme'] . '://' . $parts['host'] ) . ( isset( $parts['port'] ) ? ':' . $parts['port'] : '' );
}

/**
 * The settings page's script and the colour picker.
 *
 * @param string $hook Current admin page.
 */
function receptiongo_booking_admin_assets( $hook ) {
	if ( 'settings_page_receptiongo-booking-engine' !== $hook ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script(
		'receptiongo-booking-admin',
		plugins_url( 'assets/admin.js', RECEPTIONGO_BOOKING_FILE ),
		array( 'jquery', 'wp-color-picker' ),
		RECEPTIONGO_BOOKING_VERSION,
		true
	);
	wp_localize_script(
		'receptiongo-booking-admin',
		'receptiongoBooking',
		array(
			'checking' => __( 'Checking…', 'receptiongo-booking-engine' ),
			'messages' => array(
				'ok'               => __( 'Connected. Your website can show the booking.', 'receptiongo-booking-engine' ),
				'not_found'        => __( 'No hotel with this ID. Check the first part of your ReceptionGO guest address.', 'receptiongo-booking-engine' ),
				'not_enabled'      => __( 'Your website is not added in ReceptionGO yet: see step 1.', 'receptiongo-booking-engine' ),
				'site_not_allowed' => __( 'Another website is listed in ReceptionGO: change it to the address in step 1.', 'receptiongo-booking-engine' ),
				'unavailable'      => __( 'Your booking page is off. Turn it on in ReceptionGO: Settings → Page → Book.', 'receptiongo-booking-engine' ),
				'error'            => __( 'Could not reach ReceptionGO. Try again in a minute.', 'receptiongo-booking-engine' ),
			),
		)
	);
}

/**
 * Prints the settings page.
 */
function receptiongo_booking_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = receptiongo_booking_settings();
	$option   = RECEPTIONGO_BOOKING_OPTION;
	$site     = receptiongo_booking_origin( home_url() );
	// The check runs in this browser tab, so it can only speak for the site when the dashboard has the same address.
	$can_check = '' !== $settings['hotel'] && receptiongo_booking_origin( admin_url() ) === $site;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'ReceptionGO Booking', 'receptiongo-booking-engine' ); ?></h1>
		<p>
			<?php esc_html_e( 'Guests search, choose a room and pay on your own website. The plugin is free and works with a ReceptionGO account.', 'receptiongo-booking-engine' ); ?>
			<a href="https://receptiongo.com/docs/sdk/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Documentation', 'receptiongo-booking-engine' ); ?></a>
		</p>

		<h2><?php esc_html_e( '1. Allow this website in ReceptionGO', 'receptiongo-booking-engine' ); ?></h2>
		<p><?php esc_html_e( 'In ReceptionGO open Settings → Account → Advanced → SDK and add this address:', 'receptiongo-booking-engine' ); ?></p>
		<p><code><?php echo esc_html( $site ); ?></code></p>
		<?php if ( 0 !== strpos( $site, 'https://' ) ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'Your website does not use https://. Bookings with card payment need it: ask your hosting provider for an SSL certificate, then change the address in Settings → General.', 'receptiongo-booking-engine' ); ?></p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( '2. Connect your hotel', 'receptiongo-booking-engine' ); ?></h2>
		<form action="options.php" method="post">
			<?php settings_fields( 'receptiongo_booking_engine' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="receptiongo-hotel"><?php esc_html_e( 'Hotel ID', 'receptiongo-booking-engine' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="receptiongo-hotel" name="<?php echo esc_attr( $option ); ?>[hotel]" value="<?php echo esc_attr( $settings['hotel'] ); ?>" placeholder="villa-soleia" autocomplete="off" spellcheck="false" aria-describedby="receptiongo-hotel-help">
						<p class="description" id="receptiongo-hotel-help"><?php esc_html_e( 'The first part of your ReceptionGO guest address: villa-soleia for villa-soleia.receptiongo.com.', 'receptiongo-booking-engine' ); ?></p>
						<?php if ( $can_check ) : ?>
							<p>
								<button type="button" class="button" id="receptiongo-check" data-hotel="<?php echo esc_attr( $settings['hotel'] ); ?>"><?php esc_html_e( 'Check connection', 'receptiongo-booking-engine' ); ?></button>
								<span id="receptiongo-check-result" role="status"></span>
							</p>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="receptiongo-page"><?php esc_html_e( 'Booking page', 'receptiongo-booking-engine' ); ?></label></th>
					<td>
						<?php
						wp_dropdown_pages(
							array(
								'name'              => esc_attr( $option ) . '[page]',
								'id'                => 'receptiongo-page',
								'selected'          => absint( $settings['page'] ),
								'show_option_none'  => esc_html__( 'None: open the booking in a pop-up', 'receptiongo-booking-engine' ),
								'option_none_value' => '0',
							)
						);
						?>
						<p class="description"><?php esc_html_e( 'The page with the “ReceptionGO booking page” block. The search bar sends guests there.', 'receptiongo-booking-engine' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="receptiongo-accent"><?php esc_html_e( 'Your colour', 'receptiongo-booking-engine' ); ?></label></th>
					<td>
						<input type="text" id="receptiongo-accent" name="<?php echo esc_attr( $option ); ?>[accent]" value="<?php echo esc_attr( $settings['accent'] ); ?>">
						<p class="description"><?php esc_html_e( 'For buttons and selected dates.', 'receptiongo-booking-engine' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( '3. Add the booking to your pages', 'receptiongo-booking-engine' ); ?></h2>
		<p><?php esc_html_e( 'Search for “ReceptionGO” in the block editor, or use a shortcode in any page builder:', 'receptiongo-booking-engine' ); ?></p>
		<table class="widefat striped" style="max-width: 760px">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Shortcode', 'receptiongo-booking-engine' ); ?></th>
					<th scope="col"><?php esc_html_e( 'What it shows', 'receptiongo-booking-engine' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<tr><td><code>[receptiongo_search]</code></td><td><?php esc_html_e( 'Search bar: dates, guests and a Search button', 'receptiongo-booking-engine' ); ?></td></tr>
				<tr><td><code>[receptiongo_booking]</code></td><td><?php esc_html_e( 'The whole booking: rooms, rates, guest details and payment', 'receptiongo-booking-engine' ); ?></td></tr>
				<tr><td><code>[receptiongo_button text="Book now"]</code></td><td><?php esc_html_e( 'A button that opens the booking in a pop-up', 'receptiongo-booking-engine' ); ?></td></tr>
			</tbody>
		</table>
	</div>
	<?php
}
