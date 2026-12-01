<?php
/**
 * Loads the site widget on the public pages of the site.
 *
 * @package XlumenWebchat
 */

defined( 'ABSPATH' ) || exit;

/**
 * Base URL where the widget versions are published (`<base>/v<version>/loader.js`).
 *
 * Development only: define XLUMEN_WEBCHAT_LOADER_BASE_URL in wp-config.php to load the widget from
 * another address.
 *
 * @return string
 */
function xlumen_webchat_loader_base_url() {
	$base = 'https://static.xlumen.com.br/webchat';
	if ( defined( 'XLUMEN_WEBCHAT_LOADER_BASE_URL' ) && is_string( XLUMEN_WEBCHAT_LOADER_BASE_URL ) && '' !== XLUMEN_WEBCHAT_LOADER_BASE_URL ) {
		$base = XLUMEN_WEBCHAT_LOADER_BASE_URL;
	}
	return untrailingslashit( $base );
}

/**
 * URL of the widget loader, on the widget version pinned by the plugin.
 *
 * @return string
 */
function xlumen_webchat_loader_url() {
	return xlumen_webchat_loader_base_url() . '/v' . XLUMEN_WEBCHAT_WIDGET_VERSION . '/loader.js';
}

/**
 * Enqueues the widget loader and its command queue when a valid site widget key is saved.
 */
function xlumen_webchat_enqueue_widget() {
	$key = xlumen_webchat_get_key();
	if ( '' === $key ) {
		return;
	}

	wp_enqueue_script(
		'xlumen-webchat',
		esc_url_raw( xlumen_webchat_loader_url() ),
		array(),
		XLUMEN_WEBCHAT_WIDGET_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);

	$queue = 'window.xlumen = window.xlumen || function(){(xlumen.q=xlumen.q||[]).push(arguments)};'
		. ' xlumen(\'init\', ' . wp_json_encode( $key ) . ');';

	wp_add_inline_script( 'xlumen-webchat', $queue, 'before' );
}
add_action( 'wp_enqueue_scripts', 'xlumen_webchat_enqueue_widget' );
