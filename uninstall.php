<?php
/**
 * Removes the plugin data when the plugin is deleted.
 *
 * @package XlumenWebchat
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'xlumen_webchat_chave' );
delete_site_option( 'xlumen_webchat_chave' );
