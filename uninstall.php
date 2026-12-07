<?php
/**
 * Runs when the plugin is deleted from the plugins screen.
 *
 * Projects and their meta are left in place on purpose: deleting a plugin should
 * not delete a site's content. Only the plugin's own options are removed.
 *
 * @package ProjectShowcase
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'project_showcase_version' );
