<?php
/**
 * Custom Registration Form - GREEN IP Platform
 * Tailwind-styled with Organization and Country/Territory fields
 *
 * @package TailwindWP
 */

global $rcp_options, $rcp_level, $post, $rcp_levels_db, $rcp_register_form_atts;

$discount = ! empty( $_REQUEST['discount'] ) ? sanitize_text_field( $_REQUEST['discount'] ) : '';
$level = rcp_get_membership_level( $rcp_level );
?>

<!-- Error Messages -->
<?php rcp_show_error_messages( 'register' ); ?>

<form id="rcp_registration_form" class="rcp_form green-ip-registration-form" method="POST" action="<?php echo esc_url( rcp_get_current_url() ); ?>">

	<?php if ( $level ) { ?>
		<div class="mb-6 p-4 bg-charcoal-50 border-l-4 border-green-accent-600">
			<?php echo wpautop( wptexturize( $level->get_description() ) ); ?>
		</div>
	<?php } ?>

	<?php if ( ! is_user_logged_in() ) { ?>
		<div class="mb-8 text-center">
			<p class="text-sm text-charcoal-600">
				<?php printf( __( 'Already have an account? <a href="%s" class="text-green-accent-700 hover:text-green-accent-800 font-medium underline">Log in</a> to manage your membership.', 'rcp' ), esc_url( rcp_get_login_url( rcp_get_current_url() ) ) ); ?>
			</p>
		</div>

		<?php do_action( 'rcp_before_register_form_fields' ); ?>

		<!-- Account Information -->
		<fieldset class="mb-8">
			<legend class="text-lg font-semibold text-charcoal-900 mb-6 pb-2 border-b-2 border-charcoal-200">Account Information</legend>
			
			<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
				<!-- Username -->
				<div class="form-field">
					<label for="rcp_user_login" class="form-label">Username *</label>
					<input 
						name="rcp_user_login" 
						id="rcp_user_login" 
						class="form-input required" 
						type="text" 
						<?php if( isset( $_POST['rcp_user_login'] ) ) { echo 'value="' . esc_attr( $_POST['rcp_user_login'] ) . '"'; } ?>
					/>
				</div>

				<!-- Email -->
				<div class="form-field">
					<label for="rcp_user_email" class="form-label">Email *</label>
					<input 
						name="rcp_user_email" 
						id="rcp_user_email" 
						class="form-input required" 
						type="email" 
						<?php if( isset( $_POST['rcp_user_email'] ) ) { echo 'value="' . esc_attr( $_POST['rcp_user_email'] ) . '"'; } ?>
					/>
				</div>

				<!-- First Name -->
				<div class="form-field">
					<label for="rcp_user_first" class="form-label">First Name</label>
					<input 
						name="rcp_user_first" 
						id="rcp_user_first" 
						class="form-input" 
						type="text" 
						<?php if( isset( $_POST['rcp_user_first'] ) ) { echo 'value="' . esc_attr( $_POST['rcp_user_first'] ) . '"'; } ?>
					/>
				</div>

				<!-- Last Name -->
				<div class="form-field">
					<label for="rcp_user_last" class="form-label">Last Name</label>
					<input 
						name="rcp_user_last" 
						id="rcp_user_last" 
						class="form-input" 
						type="text" 
						<?php if( isset( $_POST['rcp_user_last'] ) ) { echo 'value="' . esc_attr( $_POST['rcp_user_last'] ) . '"'; } ?>
					/>
				</div>

				<!-- Password -->
				<div class="form-field">
					<label for="rcp_password" class="form-label">Password *</label>
					<input 
						name="rcp_user_pass" 
						id="rcp_password" 
						class="form-input required" 
						type="password"
					/>
				</div>

				<!-- Confirm Password -->
				<div class="form-field">
					<label for="rcp_password_again" class="form-label">Confirm Password *</label>
					<input 
						name="rcp_user_pass_confirm" 
						id="rcp_password_again" 
						class="form-input required" 
						type="password"
					/>
				</div>
			</div>

			<?php do_action( 'rcp_after_password_registration_field' ); ?>

		</fieldset>

		<!-- Organization & Territory Information -->
		<fieldset class="mb-8">
			<legend class="text-lg font-semibold text-charcoal-900 mb-6 pb-2 border-b-2 border-charcoal-200">BB (Broker/Bookmaker) Information</legend>
			
			<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
				<!-- Organization -->
				<div class="form-field">
					<label for="rcp_organization" class="form-label">Organization *</label>
					<input 
						name="rcp_organization" 
						id="rcp_organization" 
						class="form-input required" 
						type="text" 
						placeholder="Company or Entity Name"
						<?php if( isset( $_POST['rcp_organization'] ) ) { echo 'value="' . esc_attr( $_POST['rcp_organization'] ) . '"'; } ?>
					/>
					<p class="text-xs text-charcoal-500 mt-1">Legal entity name for licensing purposes</p>
				</div>

				<!-- Country/Territory -->
				<div class="form-field">
					<label for="rcp_territory" class="form-label">Country / Territory *</label>
					<input 
						name="rcp_territory" 
						id="rcp_territory" 
						class="form-input required" 
						type="text" 
						placeholder="Operating Territory"
						<?php if( isset( $_POST['rcp_territory'] ) ) { echo 'value="' . esc_attr( $_POST['rcp_territory'] ) . '"'; } ?>
					/>
					<p class="text-xs text-charcoal-500 mt-1">Geographic scope for GREEN IP access</p>
				</div>
			</div>
		</fieldset>

	<?php } ?>

	<?php do_action( 'rcp_before_subscription_form_fields' ); ?>

	<!-- Membership Level Selection -->
	<?php if ( ! $level ) { ?>
		<fieldset class="mb-8">
			<legend class="text-lg font-semibold text-charcoal-900 mb-6 pb-2 border-b-2 border-charcoal-200">Select Membership Level</legend>
			
			<?php
			$levels = rcp_get_membership_levels( array( 'status' => 'active', 'number' => 100 ) );
			$i      = 0;
			if( $levels ) : ?>
				<?php if ( count( $levels ) > 1 ) : ?>
					<p class="text-sm text-charcoal-600 mb-6"><?php echo apply_filters ( 'rcp_registration_choose_subscription', __( 'Choose your membership level to access GREEN IP documentation and rights.', 'rcp' ) ); ?></p>
				<?php endif; ?>
				
				<div class="space-y-4">
					<?php foreach( $levels as $key => $each_level ) : ?>
						<?php if( rcp_show_subscription_level( $each_level->get_id() ) ) : ?>
						<div class="membership-level-card">
							<label for="rcp_subscription_level_<?php echo esc_attr( $each_level->get_id() ); ?>" class="flex items-start cursor-pointer">
								<input 
									type="radio" 
									id="rcp_subscription_level_<?php echo esc_attr( $each_level->get_id() ); ?>" 
									class="mt-1 mr-4 text-green-accent-700 focus:ring-green-accent-600 w-5 h-5" 
									<?php if ( $i == 0 || ( isset( $_GET['level'] ) && $_GET['level'] == $each_level->get_id() ) ) { echo 'checked="checked"'; } ?> 
									name="rcp_level" 
									rel="<?php echo esc_attr( $each_level->get_price() ); ?>" 
									value="<?php echo esc_attr( $each_level->get_id() ); ?>" 
									<?php if( $each_level->is_lifetime() ) { echo 'data-duration="forever"'; } if ( $each_level->has_trial() ) { echo 'data-has-trial="true"'; } ?>
								/>
								<div class="flex-1">
									<div class="flex items-baseline justify-between mb-2">
										<span class="text-lg font-bold text-charcoal-900"><?php echo esc_html( $each_level->get_name() ); ?></span>
										<span class="text-2xl font-bold text-green-accent-700">
											<?php echo ! $each_level->is_free() ? rcp_currency_filter( $each_level->get_price() ) : __( 'Free', 'rcp' ); ?>
										</span>
									</div>
									<div class="text-sm text-charcoal-600 mb-2">
										<span class="font-medium">Duration:</span> 
										<?php echo ! $each_level->is_lifetime() ? $each_level->get_duration() . ' ' . rcp_filter_duration_unit( $each_level->get_duration_unit(), $each_level->get_duration() ) : __( 'Lifetime Access', 'rcp' ); ?>
										<?php if ( $each_level->get_maximum_renewals() > 0 ) : ?>
											<span class="ml-2">• <?php printf( __( '%d total payments', 'rcp' ), $each_level->get_maximum_renewals() + 1 ); ?></span>
										<?php endif; ?>
									</div>
									<?php if ( $each_level->get_description() ) : ?>
										<div class="text-sm text-charcoal-600 mt-2">
											<?php echo wpautop( $each_level->get_description() ); ?>
										</div>
									<?php endif; ?>
								</div>
							</label>
						</div>
						<?php $i++; endif; ?>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="bg-red-50 border-l-4 border-red-600 p-4">
					<p class="text-red-900 font-medium"><?php _e( 'No membership levels are currently available. Please contact support.', 'rcp' ); ?></p>
				</div>
			<?php endif; ?>
		</fieldset>
	<?php } ?>

	<!-- Discount Code -->
	<?php if ( ! function_exists( 'rcp_should_show_discounts' ) ) :
		function rcp_should_show_discounts( $level ) {
			if ( ! rcp_has_discounts() ) {
				return false;
			}
			if ( $level && $level->is_free() ) {
				return false;
			}
			return true;
		}
	endif;

	$show_discounts = rcp_should_show_discounts( $level );

	if ( $show_discounts ) : ?>
		<fieldset class="mb-8">
			<div class="form-field">
				<label for="rcp_discount_code" class="form-label">
					Discount Code
					<span class="rcp_discount_valid ml-2 text-green-accent-700 font-semibold" style="display: none;">✓ Valid</span>
					<span class="rcp_discount_invalid ml-2 text-red-600 font-semibold" style="display: none;">✗ Invalid</span>
				</label>
				<div class="flex gap-2">
					<input 
						type="text" 
						id="rcp_discount_code" 
						name="rcp_discount" 
						class="form-input flex-1" 
						value="<?php echo esc_attr( $discount ); ?>"
						placeholder="Enter discount code"
					/>
					<button type="button" class="btn-institutional-secondary px-6" id="rcp_apply_discount">
						<?php _e( 'Apply', 'rcp' ); ?>
					</button>
				</div>
			</div>
		</fieldset>
	<?php endif; ?>

	<?php
	$do_we_have_levels = isset( $levels );
	if ( $do_we_have_levels ) {
		do_action( 'rcp_after_register_form_fields', $levels );
	} else {
		do_action( 'rcp_after_register_form_fields' );
	}
	?>

	<!-- Payment Gateway -->
	<?php
	if ( ! function_exists( 'rcp_should_show_gateway_fields' ) ) :
		function rcp_should_show_gateway_fields( $level ) {
			if ( ! $level ) {
				return true;
			}
			if ( $level->is_free() ) {
				return false;
			}
			return true;
		}
	endif;

	$should_show_gateway_fields = rcp_should_show_gateway_fields( $level );

	if ( $should_show_gateway_fields ) : ?>
		<div class="rcp_gateway_fields mb-8">
			<?php
			$gateways = rcp_get_enabled_payment_gateways();
			if( count( $gateways ) > 1 ) :
				$display = rcp_has_paid_levels() ? '' : ' style="display: none;"';
				$i = 1;
				?>
				<fieldset>
					<legend class="text-lg font-semibold text-charcoal-900 mb-6 pb-2 border-b-2 border-charcoal-200">Payment Method</legend>
					<div class="space-y-3"<?php echo $display; ?>>
						<?php foreach( $gateways as $key => $gateway ) :
							$recurring = rcp_gateway_supports( $key, 'recurring' ) ? 'yes' : 'no';
							$trial    = rcp_gateway_supports( $key, 'trial' ) ? 'yes' : 'no'; ?>
							<label for="rcp_gateway_<?php echo esc_attr( $key ); ?>" class="flex items-center p-4 border border-charcoal-300 hover:border-green-accent-600 hover:bg-green-accent-50 transition-all cursor-pointer">
								<input 
									id="rcp_gateway_<?php echo esc_attr( $key );?>" 
									name="rcp_gateway" 
									type="radio" 
									class="mr-3 text-green-accent-700 focus:ring-green-accent-600 w-5 h-5" 
									value="<?php echo esc_attr( $key ); ?>" 
									data-supports-recurring="<?php echo esc_attr( $recurring ); ?>" 
									data-supports-trial="<?php echo esc_attr( $trial ); ?>" 
									<?php checked( $i, 1 ); ?>
								>
								<span class="text-charcoal-900 font-medium"><?php echo esc_html( $gateway ); ?></span>
							</label>
						<?php
						$i++;
						endforeach; ?>
					</div>
				</fieldset>
			<?php else: ?>
				<?php foreach( $gateways as $key => $gateway ) :
					$recurring = rcp_gateway_supports( $key, 'recurring' ) ? 'yes' : 'no';
					$trial = rcp_gateway_supports( $key, 'trial' ) ? 'yes' : 'no';
					?>
					<input type="hidden" name="rcp_gateway" value="<?php echo esc_attr( $key ); ?>" data-supports-recurring="<?php echo esc_attr( $recurring ); ?>" data-supports-trial="<?php echo esc_attr( $trial ); ?>"/>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<!-- Terms & Conditions -->
	<?php if ( ! empty( $rcp_options['enable_terms'] ) ) : ?>
		<fieldset class="mb-6">
			<div class="flex items-start">
				<input 
					type="checkbox" 
					id="rcp_agree_to_terms" 
					name="rcp_agree_to_terms" 
					value="1" 
					class="mt-1 mr-3 text-green-accent-700 focus:ring-green-accent-600 w-5 h-5"
				>
				<label for="rcp_agree_to_terms" class="text-sm text-charcoal-700">
					<?php
					if ( ! empty( $rcp_options['terms_link'] ) ) {
						echo '<a href="' . esc_url( $rcp_options['terms_link'] ) . '" target="_blank" class="text-green-accent-700 hover:text-green-accent-800 underline">';
					}

					if ( ! empty( $rcp_options['terms_label'] ) ) {
						echo $rcp_options['terms_label'];
					} else {
						_e( 'I agree to the terms and conditions', 'rcp' );
					}

					if ( ! empty( $rcp_options['terms_link'] ) ) {
						echo '</a>';
					}
					?>
				</label>
			</div>
		</fieldset>
	<?php endif; ?>

	<!-- Privacy Policy -->
	<?php if ( ! empty( $rcp_options['enable_privacy_policy'] ) ) : ?>
		<fieldset class="mb-6">
			<div class="flex items-start">
				<input 
					type="checkbox" 
					id="rcp_agree_to_privacy_policy" 
					name="rcp_agree_to_privacy_policy" 
					value="1" 
					class="mt-1 mr-3 text-green-accent-700 focus:ring-green-accent-600 w-5 h-5"
				>
				<label for="rcp_agree_to_privacy_policy" class="text-sm text-charcoal-700">
					<?php
					if ( ! empty( $rcp_options['privacy_policy_link'] ) ) {
						echo '<a href="' . esc_url( $rcp_options['privacy_policy_link'] ) . '" target="_blank" class="text-green-accent-700 hover:text-green-accent-800 underline">';
					}

					if ( ! empty( $rcp_options['privacy_policy_label'] ) ) {
						echo $rcp_options['privacy_policy_label'];
					} else {
						_e( 'I agree to the privacy policy', 'rcp' );
					}

					if ( ! empty( $rcp_options['privacy_policy_link'] ) ) {
						echo '</a>';
					}
					?>
				</label>
			</div>
		</fieldset>
	<?php endif; ?>

	<?php
	if ( $do_we_have_levels ) {
		do_action( 'rcp_before_registration_submit_field', $levels );
	} else {
		do_action( 'rcp_before_registration_submit_field' );
	}
	?>

	<!-- Hidden Fields & Submit -->
	<?php if ( ! empty( $_GET['rcp_redirect'] ) ) : ?>
		<input type="hidden" name="rcp_redirect" value="<?php echo esc_url( $_GET[ 'rcp_redirect' ] ) ?>"/>
	<?php endif; ?>

	<div class="mt-8 pt-6">
		<?php if ( $level ) { ?>
			<input type="hidden" name="rcp_level" class="rcp_level" value="<?php echo esc_attr( $level->get_id() ); ?>" rel="<?php echo esc_attr( $level->get_price() ); ?>" <?php if ( $level->has_trial() ) { echo 'data-has-trial="true"'; } ?> />
		<?php } ?>
		<input type="hidden" name="rcp_register_nonce" value="<?php echo wp_create_nonce('rcp-register-nonce' ); ?>"/>
		<button type="submit" name="rcp_submit_registration" id="rcp_submit" class="btn-institutional-primary w-full md:w-auto px-12 py-4 text-base">
			<?php esc_attr_e( apply_filters ( 'rcp_registration_register_button', __( 'Complete Registration', 'rcp' ) ) ); ?>
		</button>
	</div>
</form>
