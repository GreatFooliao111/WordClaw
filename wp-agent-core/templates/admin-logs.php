<?php
/**
 * Admin Logs Template
 */

if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;
$memory_table = $wpdb->prefix . 'agent_memory';
$changelog_table = $wpdb->prefix . 'agent_changelog';
$tasks_table = $wpdb->prefix . 'agent_tasks';

$recent_memory = $wpdb->get_results("SELECT * FROM {$memory_table} ORDER BY created_at DESC LIMIT 50", ARRAY_A);
$recent_changes = $wpdb->get_results("SELECT * FROM {$changelog_table} ORDER BY created_at DESC LIMIT 50", ARRAY_A);
$recent_tasks = $wpdb->get_results("SELECT * FROM {$tasks_table} ORDER BY scheduled_at DESC LIMIT 50", ARRAY_A);
?>

<div class="wrap wp-agent-logs-page">
    <h1><?php echo esc_html__('WP Agent Core - Logs & Memory', 'wp-agent-core'); ?></h1>
    
    <div class="wp-agent-stats-grid">
        <div class="wp-agent-stat-card">
            <h3><?php echo esc_html__('Total Conversations', 'wp-agent-core'); ?></h3>
            <p class="wp-agent-stat-number"><?php echo count(array_unique(array_column($recent_memory, 'session_id'))); ?></p>
        </div>
        <div class="wp-agent-stat-card">
            <h3><?php echo esc_html__('Changes Logged', 'wp-agent-core'); ?></h3>
            <p class="wp-agent-stat-number"><?php echo count($recent_changes); ?></p>
        </div>
        <div class="wp-agent-stat-card">
            <h3><?php echo esc_html__('Tasks Executed', 'wp-agent-core'); ?></h3>
            <p class="wp-agent-stat-number"><?php echo count($recent_tasks); ?></p>
        </div>
    </div>
    
    <div class="wp-agent-tabs">
        <button class="wp-agent-tab active" data-tab="memory"><?php echo esc_html__('Memory', 'wp-agent-core'); ?></button>
        <button class="wp-agent-tab" data-tab="changelog"><?php echo esc_html__('Change Log', 'wp-agent-core'); ?></button>
        <button class="wp-agent-tab" data-tab="tasks"><?php echo esc_html__('Task Queue', 'wp-agent-core'); ?></button>
    </div>
    
    <div id="tab-memory" class="wp-agent-tab-content active">
        <h2><?php echo esc_html__('Recent Memory Entries', 'wp-agent-core'); ?></h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php echo esc_html__('Time', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Session', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Role', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Content', 'wp-agent-core'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_memory as $entry): ?>
                <tr>
                    <td><?php echo esc_html($entry['created_at']); ?></td>
                    <td><?php echo esc_html(substr($entry['session_id'], 0, 20)); ?></td>
                    <td><span class="wp-agent-badge role-<?php echo esc_attr($entry['role']); ?>"><?php echo esc_html($entry['role']); ?></span></td>
                    <td><?php echo esc_html(substr($entry['content'], 0, 100)); ?>...</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div id="tab-changelog" class="wp-agent-tab-content">
        <h2><?php echo esc_html__('Change Log', 'wp-agent-core'); ?></h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php echo esc_html__('Time', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Action', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Type', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Object ID', 'wp-agent-core'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_changes as $change): ?>
                <tr>
                    <td><?php echo esc_html($change['created_at']); ?></td>
                    <td><?php echo esc_html($change['action_type']); ?></td>
                    <td><?php echo esc_html($change['object_type']); ?></td>
                    <td><?php echo esc_html($change['object_id']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div id="tab-tasks" class="wp-agent-tab-content">
        <h2><?php echo esc_html__('Task Queue', 'wp-agent-core'); ?></h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php echo esc_html__('Scheduled', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Type', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Status', 'wp-agent-core'); ?></th>
                    <th><?php echo esc_html__('Result', 'wp-agent-core'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_tasks as $task): ?>
                <tr>
                    <td><?php echo esc_html($task['scheduled_at']); ?></td>
                    <td><?php echo esc_html($task['task_type']); ?></td>
                    <td><span class="wp-agent-badge status-<?php echo esc_attr($task['status']); ?>"><?php echo esc_html($task['status']); ?></span></td>
                    <td><?php echo esc_html(substr($task['result'] ?? '', 0, 50)); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
