<?php
/** Seasonal alternative to the existing homepage hero. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="zeus-holiday zeus-holiday-home" aria-label="<?php esc_attr_e( 'Christmas and New Year special', 'zeus' ); ?>">
	<div class="zeus-holiday-home__copy">
		<p class="zeus-holiday-kicker"><?php esc_html_e( 'Christmas & New Year special', 'zeus' ); ?></p>
		<h1><?php esc_html_e( 'Kitchen Cabinets & Countertops in Orlando', 'zeus' ); ?></h1>
		<h2><?php esc_html_e( 'Your Holiday Gift from ZEUS', 'zeus' ); ?></h2>
		<div class="zeus-holiday-offer-line"><strong>30% OFF</strong><span><?php esc_html_e( 'New kitchen cabinet installation', 'zeus' ); ?></span></div>
		<p class="zeus-holiday-date"><?php esc_html_e( 'Qualifying kitchen cabinet orders · Jan 1 – Feb 28, 2027', 'zeus' ); ?></p>
		<a class="zeus-holiday-button" href="<?php echo esc_url( zeus_holiday_offer_url() ); ?>"><?php esc_html_e( 'Claim My Holiday Gift', 'zeus' ); ?> <span aria-hidden="true">↗</span></a>
		<p class="zeus-holiday-muted"><?php esc_html_e( 'In-stock and custom cabinetry for your Central Florida home.', 'zeus' ); ?></p>
	</div>
	<figure class="zeus-holiday-home__image"><?php zeus_holiday_render_image( true ); ?></figure>
</section>
