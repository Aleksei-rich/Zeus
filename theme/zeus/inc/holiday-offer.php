<?php
/**
 * Seasonal campaign for 2026/2027. Presentation and campaign availability.
 * Publishing the matching top-level page enables the promotion; reverting it
 * to draft disables links and the seasonal hero. No automatic content writes.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function zeus_holiday_offer_page() {
	static $page = null;
	static $loaded = false;
	if ( ! $loaded ) {
		$page = get_page_by_path( 'current-offers', OBJECT, 'page' );
		$loaded = true;
	}
	return $page;
}

function zeus_holiday_offer_now() {
	return new DateTimeImmutable( 'now', new DateTimeZone( 'America/New_York' ) );
}

function zeus_holiday_offer_within_window( $now ) {
	$tz = new DateTimeZone( 'America/New_York' );
	// Early inquiries may be collected; orders qualify only Jan 1–Feb 28.
	return $now >= new DateTimeImmutable( '2026-12-23 00:00:00', $tz )
		&& $now < new DateTimeImmutable( '2027-03-01 00:00:00', $tz );
}

function zeus_holiday_offer_open() {
	$page = zeus_holiday_offer_page();
	return $page && 'publish' === $page->post_status && empty( $page->post_password )
		&& zeus_holiday_offer_within_window( zeus_holiday_offer_now() )
		&& file_exists( ZEUS_THEME_DIR . '/assets/img/brooklyn-pearl-fawn-holiday-2027.webp' )
		&& function_exists( 'zeus_handle_consultation_submission_reliable' )
		&& ( ! defined( 'ZEUS_HOLIDAY_2027_DISABLED' ) || ! ZEUS_HOLIDAY_2027_DISABLED );
}

function zeus_holiday_home_active() {
	return zeus_holiday_offer_open()
		&& zeus_holiday_offer_now() < new DateTimeImmutable( '2027-01-08 00:00:00', new DateTimeZone( 'America/New_York' ) );
}

function zeus_holiday_offer_url() {
	$page = zeus_holiday_offer_page();
	return $page ? get_permalink( $page ) : home_url( '/current-offers/' );
}

function zeus_holiday_image_url() {
	$path = '/assets/img/brooklyn-pearl-fawn-holiday-2027.webp';
	return file_exists( ZEUS_THEME_DIR . $path ) ? ZEUS_THEME_URI . $path : '';
}

function zeus_holiday_render_image( $priority = false ) {
	$url = zeus_holiday_image_url();
	if ( ! $url ) {
		return;
	}
	printf(
		'<img src="%s" alt="%s" width="1448" height="1086" loading="%s" decoding="async"%s>',
		esc_url( $url ),
		esc_attr__( 'ZEUS Brooklyn Pearl and Fawn kitchen, digitally styled for the holidays', 'zeus' ),
		$priority ? 'eager' : 'lazy',
		$priority ? ' fetchpriority="high"' : ''
	);
}

function zeus_holiday_offer_assets() {
	$page = zeus_holiday_offer_page();
	if ( ( ! $page || 'publish' !== $page->post_status ) && ! is_page( 'current-offers' ) ) {
		return;
	}
	$path = '/assets/css/holiday-offer.css';
	if ( file_exists( ZEUS_THEME_DIR . $path ) ) {
		wp_enqueue_style( 'zeus-holiday-offer', ZEUS_THEME_URI . $path, array( 'zeus-style' ), (string) filemtime( ZEUS_THEME_DIR . $path ) );
	}
}
add_action( 'wp_enqueue_scripts', 'zeus_holiday_offer_assets', 40 );

/** Link the evergreen page in existing desktop/mobile primary menus. */
function zeus_holiday_offer_menu( $items, $args ) {
	$page = zeus_holiday_offer_page();
	if ( ! in_array( $args->theme_location ?? '', array( 'primary', 'footer' ), true ) || ! $page || 'publish' !== $page->post_status || ! empty( $page->post_password ) ) {
		return $items;
	}
	$url = get_permalink( $page );
	if ( false !== strpos( $items, esc_url( $url ) ) ) {
		return $items;
	}
	$active = is_page( $page->ID ) ? ' aria-current="page"' : '';
	return $items . '<li class="menu-item zeus-current-offers-link"><a href="' . esc_url( $url ) . '"' . $active . '>' . esc_html__( 'Current Offers', 'zeus' ) . '</a></li>';
}
add_filter( 'wp_nav_menu_items', 'zeus_holiday_offer_menu', 20, 2 );

/** Replace only the redundant desktop consultation FAB during the campaign. */
function zeus_holiday_offer_prepare_fab() {
	if ( zeus_holiday_offer_open() && ! is_page( 'thank-you' ) ) {
		remove_action( 'wp_footer', 'zeus_render_desktop_consultation_fab', 20 );
	}
}
add_action( 'wp', 'zeus_holiday_offer_prepare_fab' );

function zeus_holiday_offer_fab() {
	if ( ! zeus_holiday_offer_open() || is_page( 'thank-you' ) ) {
		return;
	}
	$url = zeus_holiday_offer_url();
	if ( is_page( 'current-offers' ) ) {
		$url .= '#claim';
	}
	?>
	<a class="zeus-holiday-fab" href="<?php echo esc_url( $url ); ?>" aria-label="<?php esc_attr_e( 'Claim your ZEUS gift: 30% off new kitchen cabinet installation', 'zeus' ); ?>">
		<span class="zeus-holiday-fab__gift" aria-hidden="true">🎁</span>
		<span><strong><?php esc_html_e( 'ZEUS Gift · 30% OFF', 'zeus' ); ?></strong><?php esc_html_e( 'Cabinet installation', 'zeus' ); ?></span>
		<span class="zeus-holiday-fab__claim"><?php esc_html_e( 'Claim →', 'zeus' ); ?></span>
	</a>
	<?php
}
add_action( 'wp_footer', 'zeus_holiday_offer_fab', 21 );

/** Form nonce and transient error values must never be shared via full-page cache. */
function zeus_holiday_offer_no_cache() {
	if ( is_page( 'current-offers' ) ) {
		nocache_headers();
	}
}
add_action( 'template_redirect', 'zeus_holiday_offer_no_cache', 1 );

/**
 * Campaign metadata and eligibility window are enforced before the standard
 * public endpoint validates and stores the consultation. The core handler
 * still owns the nonce, rate limit, sanitization, private storage and mail.
 */
function zeus_holiday_offer_prepare_submission() {
	if ( 'POST' !== strtoupper( (string) ( $_SERVER['REQUEST_METHOD'] ?? '' ) )
		|| '1' !== ( $_GET['zeus_consultation_submit'] ?? '' )
		|| 'holiday-2027' !== ( $_POST['zeus_campaign'] ?? '' ) ) {
		return;
	}
	if ( ! zeus_holiday_offer_open() ) {
		nocache_headers();
		if ( function_exists( 'zeus_consultation_error_response' ) ) {
			zeus_consultation_error_response( zeus_holiday_offer_url(), array( '_form' => __( 'This offer is no longer available. Please contact ZEUS for current options.', 'zeus' ) ), array(), 410 );
		}
		wp_safe_redirect( zeus_holiday_offer_url() );
		exit;
	}
	$_POST['project_type'] = 'kitchen';
	$_POST['description'] = '[ZEUS HOLIDAY GIFT 2027] Requested 30% off installation of new kitchen cabinets. Qualifying cabinet orders January 1–February 28, 2027; eligibility to be confirmed.';
	$_POST['zeus_redirect_to'] = zeus_holiday_offer_url();
}
add_action( 'template_redirect', 'zeus_holiday_offer_prepare_submission', -1 );

/** Don't leave time-limited offer promises in snippets after campaign expiry. */
function zeus_holiday_offer_description() {
	return zeus_holiday_offer_open()
		? __( 'Your Holiday Gift from ZEUS: save 30% on installation of new kitchen cabinets ordered January 1–February 28, 2027. Orlando and Central Florida.', 'zeus' )
		: __( 'Explore current kitchen cabinet and installation offers from ZEUS Cabinets & Countertops in Orlando and Central Florida.', 'zeus' );
}

function zeus_holiday_offer_title( $parts ) {
	if ( is_page( 'current-offers' ) ) {
		$parts = array( 'title' => zeus_holiday_offer_open()
			? __( '30% Off Cabinet Installation | Current Offers | ZEUS', 'zeus' )
			: __( 'Current Offers | Kitchen Cabinets Orlando | ZEUS', 'zeus' ) );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'zeus_holiday_offer_title', 30 );
