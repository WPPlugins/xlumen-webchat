<?php
/**
 * Plugin Name:       xLumen Webchat
 * Description:       Adds the xLumen site widget (Webchat and WhatsApp) to your site. Paste the site widget key from xLumen and the widget shows up on every public page.
 * Version:           2.4.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            AG21
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       xlumen-webchat
 *
 * @package XlumenWebchat
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plugin version.
 */
define( 'XLUMEN_WEBCHAT_PLUGIN_VERSION', '2.4.1' );

/**
 * Version of the Webchat widget the plugin loads (`<base>/v<version>/loader.js`), independent of the plugin version.
 */
define( 'XLUMEN_WEBCHAT_WIDGET_VERSION', '2.4.0' );

/**
 * Name of the option that stores the site widget key.
 */
define( 'XLUMEN_WEBCHAT_OPTION', 'xlumen_webchat_chave' );

/**
 * Format of the site widget key: "xcw_" followed by 32 base64url characters.
 */
define( 'XLUMEN_WEBCHAT_KEY_PATTERN', '/^xcw_[A-Za-z0-9_-]{32}$/' );

require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/frontend.php';

/**
 * Whether the value has the format of a site widget key.
 *
 * @param mixed $value Value to check.
 * @return bool
 */
function xlumen_webchat_is_valid_key( $value ) {
	return is_string( $value ) && 1 === preg_match( XLUMEN_WEBCHAT_KEY_PATTERN, $value );
}

/**
 * Saved site widget key, or an empty string when there is no valid key.
 *
 * @return string
 */
function xlumen_webchat_get_key() {
	$key = get_option( XLUMEN_WEBCHAT_OPTION, '' );
	return xlumen_webchat_is_valid_key( $key ) ? $key : '';
}
