<?php
/**
 * Family application form or status (design vendor-02, vendor-03).
 *
 * Works without JavaScript: posts to admin-post.php, errors come back through a short-lived transient.
 *
 * @package Nawl\Core
 */

use Nawl\Core\Config\Country;
use Nawl\Core\Vendors\ApplicationService;
use Nawl\Core\Vendors\VendorRepository;

defined( 'ABSPATH' ) || exit;

$nawl_here = get_permalink() ? get_permalink() : home_url( '/join/' );

if ( ! is_user_logged_in() ) {
	?>
	<div <?php echo get_block_wrapper_attributes( array( 'class' => 'nawl-apply' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes it. ?> id="nawl-apply">
		<h2><?php esc_html_e( 'Open your store', 'nawl-core' ); ?></h2>
		<p><?php esc_html_e( 'Sign in or create an account first. It takes a minute.', 'nawl-core' ); ?></p>
		<p class="nawl-apply__actions">
			<a class="wp-element-button" href="<?php echo esc_url( wp_login_url( $nawl_here ) ); ?>"><?php esc_html_e( 'Sign in', 'nawl-core' ); ?></a>
			<?php if ( get_option( 'users_can_register' ) ) : ?>
				<a href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( 'Create an account', 'nawl-core' ); ?></a>
			<?php endif; ?>
		</p>
	</div>
	<?php
	return;
}

$nawl_user_id = get_current_user_id();
$nawl_vendor  = VendorRepository::find_by_user( $nawl_user_id );
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display flag only.
$nawl_flag  = isset( $_GET['nawl_apply'] ) ? sanitize_key( $_GET['nawl_apply'] ) : '';
$nawl_saved = get_transient( 'nawl_apply_form_' . $nawl_user_id );
if ( $nawl_saved ) {
	delete_transient( 'nawl_apply_form_' . $nawl_user_id );
}
$nawl_errors = is_array( $nawl_saved ) ? (array) $nawl_saved['errors'] : array();
$nawl_old    = is_array( $nawl_saved ) ? (array) $nawl_saved['input'] : array();

if ( $nawl_vendor && 'rejected' !== $nawl_vendor->status ) {
	$nawl_messages                  = array(
		'pending'   => array( __( 'We received your application', 'nawl-core' ), __( 'We review it within 48 hours and email you the answer.', 'nawl-core' ) ),
		'approved'  => array( __( 'Your store is approved', 'nawl-core' ), __( 'Add your first product from your dashboard.', 'nawl-core' ) ),
		'suspended' => array( __( 'Your store is paused', 'nawl-core' ), (string) $nawl_vendor->status_reason ),
	);
	list( $nawl_title, $nawl_text ) = $nawl_messages[ $nawl_vendor->status ] ?? array( '', '' );
	?>
	<div <?php echo get_block_wrapper_attributes( array( 'class' => 'nawl-apply nawl-apply--status' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes it. ?> id="nawl-apply" role="status">
		<h2><?php echo esc_html( $nawl_title ); ?></h2>
		<p><strong><?php echo esc_html( $nawl_vendor->store_name ); ?></strong></p>
		<p><?php echo esc_html( $nawl_text ); ?></p>
		<?php if ( 'approved' === $nawl_vendor->status ) : ?>
			<p><a class="wp-element-button" href="<?php echo esc_url( home_url( '/vendor/' ) ); ?>"><?php esc_html_e( 'Go to your dashboard', 'nawl-core' ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php
	return;
}

$nawl_field_error = static function ( string $key ) use ( $nawl_errors ): string {
	if ( empty( $nawl_errors[ $key ] ) ) {
		return '';
	}
	return '<p class="nawl-apply__error" id="nawl-err-' . esc_attr( $key ) . '">' . esc_html( $nawl_errors[ $key ] ) . '</p>';
};
$nawl_invalid     = static fn( string $key ): string => empty( $nawl_errors[ $key ] ) ? '' : ' aria-invalid="true" aria-describedby="nawl-err-' . esc_attr( $key ) . '"';
$nawl_old_cats    = (array) ( $nawl_old['categories'] ?? array_filter( explode( ',', (string) ( $nawl_vendor->categories ?? '' ) ) ) );
$nawl_old_city    = (string) ( $nawl_old['city'] ?? ( $nawl_vendor->city ?? '' ) );
$nawl_old_name    = (string) ( $nawl_old['store_name'] ?? ( $nawl_vendor->store_name ?? '' ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'nawl-apply' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes it. ?> id="nawl-apply">
	<h2><?php esc_html_e( 'Open your store', 'nawl-core' ); ?></h2>

	<?php if ( $nawl_vendor ) : // Only a rejected application reaches the form. ?>
		<div class="nawl-apply__notice" role="status">
			<p><strong><?php esc_html_e( 'We could not approve your last application.', 'nawl-core' ); ?></strong></p>
			<p><?php echo esc_html( (string) $nawl_vendor->status_reason ); ?></p>
			<p><?php esc_html_e( 'Fix it and send it again.', 'nawl-core' ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( $nawl_errors ) : ?>
		<div class="nawl-apply__notice nawl-apply__notice--error" role="alert">
			<p><?php esc_html_e( 'Please fix the fields marked below.', 'nawl-core' ); ?></p>
			<?php echo $nawl_field_error( 'nawl_rate_limited' ) . $nawl_field_error( 'nawl_already_applied' ) . $nawl_field_error( 'nawl_file_save' ) . $nawl_field_error( 'nawl_apply_failed' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>
		</div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" novalidate>
		<input type="hidden" name="action" value="nawl_vendor_apply">
		<?php wp_nonce_field( 'nawl_vendor_apply' ); ?>

		<p class="nawl-apply__field">
			<label for="nawl-store-name"><?php esc_html_e( 'Store name', 'nawl-core' ); ?></label>
			<input id="nawl-store-name" name="store_name" type="text" maxlength="60" required autocomplete="organization" value="<?php echo esc_attr( $nawl_old_name ); ?>"<?php echo $nawl_invalid( 'store_name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>>
			<span class="nawl-apply__hint"><?php esc_html_e( 'Buyers see it exactly as you write it.', 'nawl-core' ); ?></span>
			<?php echo $nawl_field_error( 'store_name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>
		</p>

		<p class="nawl-apply__field">
			<label for="nawl-city"><?php esc_html_e( 'City', 'nawl-core' ); ?></label>
			<select id="nawl-city" name="city" required<?php echo $nawl_invalid( 'city' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>>
				<option value=""><?php esc_html_e( 'Choose…', 'nawl-core' ); ?></option>
				<?php foreach ( Country::cities() as $nawl_slug => $nawl_name ) : ?>
					<option value="<?php echo esc_attr( $nawl_slug ); ?>" <?php selected( $nawl_old_city, $nawl_slug ); ?>><?php echo esc_html( $nawl_name ); ?></option>
				<?php endforeach; ?>
			</select>
			<span class="nawl-apply__hint"><?php esc_html_e( 'City not listed? Choose “Another city” and we will tell you when we open there.', 'nawl-core' ); ?></span>
			<?php echo $nawl_field_error( 'city' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>
		</p>

		<fieldset class="nawl-apply__field nawl-apply__chips"<?php echo $nawl_invalid( 'categories' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>>
			<legend><?php esc_html_e( 'What do you make?', 'nawl-core' ); ?></legend>
			<?php foreach ( ApplicationService::categories() as $nawl_slug => $nawl_name ) : ?>
				<label><input type="checkbox" name="categories[]" value="<?php echo esc_attr( $nawl_slug ); ?>" <?php checked( in_array( $nawl_slug, $nawl_old_cats, true ) ); ?>> <span><?php echo esc_html( $nawl_name ); ?></span></label>
			<?php endforeach; ?>
			<?php echo $nawl_field_error( 'categories' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>
		</fieldset>

		<div class="nawl-apply__notice">
			<p><strong><?php esc_html_e( 'Selling food?', 'nawl-core' ); ?></strong> <?php esc_html_e( 'Before your first food product we ask for the health certificate of everyone who cooks, and a productive family certificate or a freelance document for food. We remind you a month before a certificate expires.', 'nawl-core' ); ?></p>
		</div>

		<p class="nawl-apply__field">
			<label for="nawl-id-number"><?php esc_html_e( 'National ID or residence number', 'nawl-core' ); ?></label>
			<input id="nawl-id-number" name="id_number" type="text" inputmode="numeric" autocomplete="off" maxlength="14" required<?php echo $nawl_invalid( 'id_number' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>>
			<span class="nawl-apply__hint"><?php esc_html_e( 'We keep only a scrambled copy to make sure each ID opens one store.', 'nawl-core' ); ?></span>
			<?php echo $nawl_field_error( 'id_number' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>
		</p>

		<p class="nawl-apply__field">
			<label for="nawl-id-document"><?php esc_html_e( 'Photo of your ID', 'nawl-core' ); ?></label>
			<input id="nawl-id-document" name="id_document" type="file" accept="image/jpeg,image/png,image/webp,application/pdf" required<?php echo $nawl_invalid( 'id_document' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>>
			<span class="nawl-apply__hint"><?php esc_html_e( 'Photo or PDF, up to 10 MB.', 'nawl-core' ); ?></span>
			<?php echo $nawl_field_error( 'id_document' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>
		</p>

		<p class="nawl-apply__field">
			<label for="nawl-freelance"><?php esc_html_e( 'Freelance document (optional now)', 'nawl-core' ); ?></label>
			<input id="nawl-freelance" name="freelance_document" type="file" accept="image/jpeg,image/png,image/webp,application/pdf"<?php echo $nawl_invalid( 'freelance_document' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>>
			<span class="nawl-apply__hint"><?php esc_html_e( 'Photo or PDF, up to 10 MB.', 'nawl-core' ); ?></span>
			<?php echo $nawl_field_error( 'freelance_document' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?>
		</p>

		<p class="nawl-apply__hint"><?php esc_html_e( 'We use the documents only to check who you are. Nobody else sees them.', 'nawl-core' ); ?></p>

		<p><button type="submit" class="wp-element-button"><?php esc_html_e( 'Send the application', 'nawl-core' ); ?></button></p>
	</form>
</div>
