<?php
/**
 * Current Offers evergreen page. Only the seasonal content expires.
 */
get_header();
$zeus_active = zeus_holiday_offer_open();
$zeus_preview = is_preview() && current_user_can( 'edit_post', get_queried_object_id() )
	&& zeus_holiday_offer_within_window( zeus_holiday_offer_now() );
?>
<div class="zeus-holiday zeus-holiday-current">
	<div class="zeus-holiday-current__wrap">
		<?php zeus_render_breadcrumbs(); ?>
		<div class="zeus-holiday-current__title">
			<div><p class="zeus-holiday-kicker">ZEUS Cabinets &amp; Countertops</p><h1><?php esc_html_e( 'Current Offers', 'zeus' ); ?></h1></div>
			<p><?php esc_html_e( 'Orlando & Central Florida', 'zeus' ); ?></p>
		</div>
		<?php if ( $zeus_active || $zeus_preview ) : ?>
			<div class="zeus-holiday-campaign">
				<div class="zeus-holiday-campaign__art">
					<?php zeus_holiday_render_image( true ); ?>
					<div class="zeus-holiday-campaign__copy">
						<p class="zeus-holiday-kicker"><?php esc_html_e( 'Christmas & New Year', 'zeus' ); ?></p>
						<h2><?php esc_html_e( 'Your Holiday Gift from ZEUS', 'zeus' ); ?></h2>
						<div class="zeus-holiday-offer-line"><strong>30% OFF</strong><span><?php esc_html_e( 'New kitchen cabinet installation', 'zeus' ); ?></span></div>
						<p class="zeus-holiday-date"><?php esc_html_e( 'January 1 – February 28, 2027', 'zeus' ); ?></p>
						<p><?php esc_html_e( 'Order new kitchen cabinets during the offer period and save 30% on the cost of installing them.', 'zeus' ); ?></p>
					</div>
				</div>
				<div class="zeus-holiday-form-card" id="claim">
					<p class="zeus-holiday-kicker"><?php esc_html_e( 'Claim your gift', 'zeus' ); ?></p>
					<h2><?php esc_html_e( 'Make your new kitchen a reality.', 'zeus' ); ?></h2>
					<p><?php esc_html_e( 'Tell us where and how to reach you. We’ll contact you to discuss the offer and your kitchen project.', 'zeus' ); ?></p>
					<?php if ( $zeus_active ) : ?>
						<?php get_template_part( 'template-parts/holiday-offer-form' ); ?>
					<?php else : ?>
						<p role="status"><?php esc_html_e( 'Draft preview — the lead form becomes available when this page is published.', 'zeus' ); ?></p>
						<?php get_template_part( 'template-parts/holiday-offer-form', null, array( 'preview' => true ) ); ?>
					<?php endif; ?>
				</div>
			</div>
			<div class="zeus-holiday-terms"><b><?php esc_html_e( 'Offer details:', 'zeus' ); ?></b> <?php esc_html_e( '30% off the installation cost of new kitchen cabinets ordered from ZEUS from January 1 through February 28, 2027, inclusive. The discount applies to cabinet installation only, not the cabinets, countertops or other services. Submitting a request does not place an order or automatically qualify it for the discount.', 'zeus' ); ?></div>
			<p class="zeus-holiday-photo-note"><?php esc_html_e( 'Brooklyn Pearl & Fawn — ZEUS project photo with digitally added holiday styling.', 'zeus' ); ?></p>
		<?php else : ?>
			<div class="zeus-holiday-empty">
				<p><?php esc_html_e( 'There are no active promotional offers at this time. Contact us for your kitchen cabinet project and current options.', 'zeus' ); ?></p>
				<a class="zeus-holiday-button" href="<?php echo esc_url( zeus_consultation_url() ); ?>"><?php esc_html_e( 'Request Free Consultation', 'zeus' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php get_footer(); ?>
