<?php
/**
 * WP Agent Core - Uninstall Handler
 * 
 * Removes all plugin data when deleted from WordPress admin.
 * 
 * @package WP_Agent_Core
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Only run if uninstalling, not deactivating
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Security check: only allow users with manage_options capability
if (!current_user_can('manage_options')) {
    exit;
}

global $wpdb;

// Drop plugin tables
$tables = array(
    $wpdb->prefix . 'agent_memory',
    $wpdb->prefix . 'agent_tasks',
    $wpdb->prefix . 'agent_changelog'
);

foreach ($tables as $table) {
    $wpdb->query("DROP TABLE IF EXISTS {$table}");
}

// Delete all plugin options
$options = array(
    'wp_agent_core_version',
    'wp_agent_core_api_key',
    'wp_agent_core_provider',
    'wp_agent_core_auto_mode',
    'wp_agent_core_language',
    'wp_agent_core_conversation_language',
    'wp_agent_core_hourly_seo',
    'wp_agent_core_webhook_secret'
);

foreach ($options as $option) {
    delete_option($option);
}

// Clear any scheduled hooks
wp_clear_scheduled_hook('wp_agent_hourly_task');
wp_clear_scheduled_hook('wp_agent_daily_task');
wp_clear_scheduled_hook('wp_agent_process_queue');

// Delete transients
delete_transient('wp_agent_rate_limit');
delete_transient('wp_agent_connection_test');

// Note: Does not remove uploaded files or external service data
// Users should manually clean those if needed
