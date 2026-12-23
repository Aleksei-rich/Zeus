<?php
/** Four-field campaign form. Existing consultation handler is reused. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$zeus_preview_form = ! empty( $args['preview'] );
$zeus_form_data = ! $zeus_preview_form && function_exists( 'zeus_get_form_error_data' ) ? zeus_get_form_error_data() : null;
$zeus_errors = $zeus_form_data['errors'] ?? array();
$zeus_values = $zeus_form_data['values'] ?? array();
$zeus_fields = array(
	'zip' => array( 'label' => __( 'ZIP Code', 'zeus' ), 'type' => 'text', 'autocomplete' => 'postal-code', 'placeholder' => '34786' ),
	'phone' => array( 'label' => __( 'Phone', 'zeus' ), 'type' => 'tel', 'autocomplete' => 'tel', 'placeholder' => '(000) 000-0000' ),
	'name' => array( 'label' => __( 'Full Name', 'zeus' ), 'type' => 'text', 'autocomplete' => 'name', 'placeholder' => __( 'Your name', 'zeus' ) ),
	'email' => array( 'label' => __( 'Email', 'zeus' ), 'type' => 'email', 'autocomplete' => 'email', 'placeholder' => 'you@example.com' ),
);
$zeus_endpoint = add_query_arg( 'zeus_consultation_submit', '1', home_url( '/consultation/' ) );
$zeus_privacy = get_privacy_policy_url() ?: home_url( '/privacy-policy/' );
?>
<?php if ( $zeus_errors ) : ?>
	<div class="zeus-holiday-error" role="alert"><?php echo esc_html( $zeus_errors['_form'] ?? __( 'Please fix the highlighted fields and try again.', 'zeus' ) ); ?></div>
<?php endif; ?>
<form class="zeus-holiday-form zeus-form" method="post" action="<?php echo esc_url( $zeus_endpoint ); ?>" enctype="multipart/form-data" <?php if ( ! $zeus_preview_form ) : ?>data-zeus-consultation-form<?php endif; ?>>
	<?php if ( ! $zeus_preview_form ) : ?>
		<input type="hidden" name="action" value="zeus_submit_consultation">
		<input type="hidden" name="zeus_campaign" value="holiday-2027">
		<input type="hidden" name="zeus_redirect_to" value="<?php echo esc_url( zeus_holiday_offer_url() ); ?>">
		<input type="hidden" name="zeus_form_ts" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="project_type" value="kitchen">
		<input type="hidden" name="description" value="[ZEUS HOLIDAY GIFT 2027] New kitchen cabinet installation discount request.">
		<?php wp_nonce_field( 'zeus_submit_consultation', 'zeus_consultation_nonce' ); ?>
		<div class="zeus-visually-hidden" aria-hidden="true"><label for="zeus-holiday-website"><?php esc_html_e( 'Leave this field empty', 'zeus' ); ?></label><input type="text" id="zeus-holiday-website" name="zeus_website" tabindex="-1" autocomplete="off"></div>
	<?php endif; ?>
	<?php foreach ( $zeus_fields as $key => $field ) : ?>
		<?php if ( 'zip' === $key ) : ?><div class="zeus-holiday-fields"><?php endif; ?>
		<div class="zeus-holiday-field">
			<label for="zeus-holiday-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?> *</label>
			<input id="zeus-holiday-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $field['type'] ); ?>" autocomplete="<?php echo esc_attr( $field['autocomplete'] ); ?>" placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>" value="<?php echo esc_attr( $zeus_values[ $key ] ?? '' ); ?>" required
				<?php if ( 'zip' === $key ) : ?> inputmode="numeric" pattern="[0-9]{5}(\-[0-9]{4})?"<?php endif; ?>
				<?php if ( isset( $zeus_errors[ $key ] ) ) : ?> aria-invalid="true" aria-describedby="zeus-holiday-<?php echo esc_attr( $key ); ?>-error"<?php endif; ?>
				<?php if ( $zeus_preview_form ) : ?>disabled<?php endif; ?>>
			<?php if ( isset( $zeus_errors[ $key ] ) ) : ?><p class="zeus-form__error" id="zeus-holiday-<?php echo esc_attr( $key ); ?>-error"><?php echo esc_html( $zeus_errors[ $key ] ); ?></p><?php endif; ?>
		</div>
		<?php if ( 'phone' === $key ) : ?></div><?php endif; ?>
	<?php endforeach; ?>
	<p class="zeus-holiday-consent"><?php esc_html_e( 'By submitting, you ask ZEUS to contact you by phone or email about this offer. No marketing subscription is required.', 'zeus' ); ?> <a href="<?php echo esc_url( $zeus_privacy ); ?>"><?php esc_html_e( 'Privacy Policy', 'zeus' ); ?></a>.</p>
	<button type="submit" class="zeus-holiday-button zeus-holiday-button--block" data-zeus-submit <?php if ( $zeus_preview_form ) : ?>disabled<?php endif; ?>><?php esc_html_e( 'Claim My 30% Gift', 'zeus' ); ?> <span aria-hidden="true">→</span></button>
</form>
