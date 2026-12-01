<?php
/**
 * Settings page: Settings > xLumen Webchat, with the site widget key.
 *
 * @package XlumenWebchat
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the site widget key option, its section and its field.
 */
function xlumen_webchat_register_settings() {
	register_setting(
		'xlumen_webchat',
		XLUMEN_WEBCHAT_OPTION,
		array(
			'type'              => 'string',
			'default'           => '',
			'show_in_rest'      => false,
			'sanitize_callback' => 'xlumen_webchat_sanitize_key',
		)
	);

	add_settings_section(
		'xlumen_webchat_main',
		'',
		'__return_false',
		'xlumen-webchat'
	);

	add_settings_field(
		'xlumen_webchat_key',
		__( 'Site widget key', 'xlumen-webchat' ),
		'xlumen_webchat_render_key_field',
		'xlumen-webchat',
		'xlumen_webchat_main',
		array( 'label_for' => 'xlumen_webchat_key' )
	);
}
add_action( 'admin_init', 'xlumen_webchat_register_settings' );

/**
 * Validates the site widget key. An empty value turns the widget off; an invalid value keeps the saved key.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function xlumen_webchat_sanitize_key( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';

	if ( '' === $value || xlumen_webchat_is_valid_key( $value ) ) {
		return $value;
	}

	add_settings_error(
		XLUMEN_WEBCHAT_OPTION,
		'xlumen_webchat_invalid_key',
		__( 'The site widget key was not saved: it must start with "xcw_" followed by 32 letters, numbers, "-" or "_". Copy it again from the Installation tab of the widget in Site widgets in xLumen.', 'xlumen-webchat' ),
		'error'
	);

	$previous = get_option( XLUMEN_WEBCHAT_OPTION, '' );
	return is_string( $previous ) ? $previous : '';
}

/**
 * Adds the page under Settings.
 */
function xlumen_webchat_add_settings_page() {
	add_options_page(
		__( 'xLumen Webchat', 'xlumen-webchat' ),
		__( 'xLumen Webchat', 'xlumen-webchat' ),
		'manage_options',
		'xlumen-webchat',
		'xlumen_webchat_render_settings_page'
	);
}
add_action( 'admin_menu', 'xlumen_webchat_add_settings_page' );

/**
 * Renders the site widget key field.
 */
function xlumen_webchat_render_key_field() {
	$value = get_option( XLUMEN_WEBCHAT_OPTION, '' );
	?>
	<input
		type="text"
		id="xlumen_webchat_key"
		name="<?php echo esc_attr( XLUMEN_WEBCHAT_OPTION ); ?>"
		value="<?php echo esc_attr( is_string( $value ) ? $value : '' ); ?>"
		class="regular-text code"
		placeholder="xcw_..."
		autocomplete="off"
		spellcheck="false"
		aria-describedby="xlumen_webchat_key_description"
	/>
	<p class="description" id="xlumen_webchat_key_description">
		<?php esc_html_e( 'In xLumen, open Site widgets, open the widget and copy the site widget key from the Installation tab. Leave the field empty to turn the widget off.', 'xlumen-webchat' ); ?>
	</p>
	<?php
}

/**
 * Renders the settings page.
 */
function xlumen_webchat_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$active = '' !== xlumen_webchat_get_key();
	$host   = wp_parse_url( home_url(), PHP_URL_HOST );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<?php if ( $active ) : ?>
			<div class="notice notice-success inline">
				<p><?php esc_html_e( 'The widget is active on the public pages of this site.', 'xlumen-webchat' ); ?></p>
			</div>
		<?php else : ?>
			<div class="notice notice-info inline">
				<p><?php esc_html_e( 'The widget is off: no site widget key is saved.', 'xlumen-webchat' ); ?></p>
			</div>
		<?php endif; ?>

		<p><?php esc_html_e( 'The channels, button appearance and position of the widget come from the site widget in xLumen, and the chat appearance comes from the Webchat channel. Changes made there show up here without changing the plugin.', 'xlumen-webchat' ); ?></p>

		<div class="notice notice-warning inline">
			<p>
				<?php
				if ( is_string( $host ) && '' !== $host ) {
					printf(
						/* translators: %s: domain of this site. */
						esc_html__( 'The domain of this site (%s) must be in the list of authorized domains of the site widget in xLumen (Domains tab). Otherwise the widget does not show up and visitors see no error.', 'xlumen-webchat' ),
						'<code>' . esc_html( $host ) . '</code>'
					);
				} else {
					esc_html_e( 'The domain of this site must be in the list of authorized domains of the site widget in xLumen (Domains tab). Otherwise the widget does not show up and visitors see no error.', 'xlumen-webchat' );
				}
				?>
			</p>
		</div>

		<form action="options.php" method="post">
			<?php
			settings_fields( 'xlumen_webchat' );
			do_settings_sections( 'xlumen-webchat' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Adds a "Settings" link to the plugin row on the Plugins screen.
 *
 * @param string[] $links Action links of the plugin.
 * @return string[]
 */
function xlumen_webchat_action_links( $links ) {
	$settings = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=xlumen-webchat' ) ),
		esc_html__( 'Settings', 'xlumen-webchat' )
	);
	array_unshift( $links, $settings );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/xlumen-webchat.php' ), 'xlumen_webchat_action_links' );
