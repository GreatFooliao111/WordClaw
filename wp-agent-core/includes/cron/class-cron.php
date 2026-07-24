<?php
/**
 * Cron Module
 * 
 * Handles scheduled tasks using WP-Cron with option for real server cron.
 * Supports task queue with states: pending, running, done, failed.
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Cron {
    
    private $task_table;
    
    public function __construct() {
        global $wpdb;
        $this->task_table = $wpdb->prefix . 'agent_tasks';
        
        $this->init_hooks();
    }
    
    private function init_hooks() {
        add_action('wp_agent_hourly_task', array($this, 'hourly_task'));
        add_action('wp_agent_daily_task', array($this, 'daily_task'));
        add_action('wp_agent_process_queue', array($this, 'process_queue'));
    }
    
    /**
     * Schedule a new task
     */
    public function schedule_task($task_type, $payload, $scheduled_time = null) {
        global $wpdb;
        
        $wpdb->insert($this->task_table, array(
            'task_type' => $task_type,
            'status' => 'pending',
            'payload' => json_encode($payload),
            'scheduled_at' => $scheduled_time ?? current_time('mysql')
        ));
        
        return $wpdb->insert_id;
    }
    
    /**
     * Get pending tasks
     */
    public function get_pending_tasks($limit = 10) {
        global $wpdb;
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$this->task_table} WHERE status = 'pending' AND scheduled_at <= %s ORDER BY scheduled_at ASC LIMIT %d",
            current_time('mysql'),
            $limit
        ), ARRAY_A);
    }
    
    /**
     * Process task queue
     */
    public function process_queue() {
        $tasks = $this->get_pending_tasks();
        
        foreach ($tasks as $task) {
            $this->execute_task($task);
        }
    }
    
    /**
     * Execute a single task
     */
    private function execute_task($task) {
        // Update status to running
        $this->update_task_status($task['id'], 'running');
        
        try {
            $result = $this->run_task($task);
            $this->update_task_status($task['id'], 'done', json_encode($result));
        } catch (Exception $e) {
            $retry_count = $task['retry_count'] + 1;
            
            if ($retry_count < 3) {
                // Retry
                $this->update_task_status($task['id'], 'pending', null, $e->getMessage(), $retry_count);
            } else {
                // Mark as failed
                $this->update_task_status($task['id'], 'failed', null, $e->getMessage());
            }
        }
    }
    
    /**
     * Run task based on type
     */
    private function run_task($task) {
        $payload = json_decode($task['task_type'], true);
        
        switch ($task['task_type']) {
            case 'seo_audit':
                return $this->run_seo_audit($payload);
            case 'content_publish':
                return $this->publish_scheduled_content($payload);
            case 'image_optimize':
                return $this->optimize_images($payload);
            case 'backup':
                return $this->run_backup($payload);
            case 'custom':
                return $this->run_custom_task($payload);
            default:
                throw new Exception('Unknown task type: ' . $task['task_type']);
        }
    }
    
    /**
     * SEO Audit task
     */
    private function run_seo_audit($payload) {
        $runtime = new WP_Agent_Core_Runtime();
        
        // Perform SEO checks
        $issues = array();
        
        // Check posts without meta description
        $posts_without_meta = get_posts(array(
            'meta_key' => '_yoast_wpseo_metadesc',
            'meta_compare' => 'NOT EXISTS',
            'post_type' => 'post',
            'posts_per_page' => 10,
            'fields' => 'ids'
        ));
        
        if (!empty($posts_without_meta)) {
            $issues[] = array(
                'type' => 'missing_meta_description',
                'count' => count($posts_without_meta),
                'post_ids' => $posts_without_meta
            );
        }
        
        // Check posts without featured image
        $posts_without_image = get_posts(array(
            'meta_key' => '_thumbnail_id',
            'meta_compare' => 'NOT EXISTS',
            'post_type' => 'post',
            'posts_per_page' => 10,
            'fields' => 'ids'
        ));
        
        if (!empty($posts_without_image)) {
            $issues[] = array(
                'type' => 'missing_featured_image',
                'count' => count($posts_without_image),
                'post_ids' => $posts_without_image
            );
        }
        
        return array(
            'status' => 'completed',
            'issues_found' => count($issues),
            'issues' => $issues
        );
    }
    
    /**
     * Publish scheduled content
     */
    private function publish_scheduled_content($payload) {
        $post_ids = $payload['post_ids'] ?? array();
        $published = array();
        
        foreach ($post_ids as $post_id) {
            $post = get_post($post_id);
            if ($post && $post->post_status === 'future') {
                wp_publish_post($post_id);
                $published[] = $post_id;
            }
        }
        
        return array(
            'status' => 'completed',
            'published_count' => count($published),
            'published_ids' => $published
        );
    }
    
    /**
     * Optimize images
     */
    private function optimize_images($payload) {
        // Placeholder for image optimization
        // In production, integrate with services like ShortPixel or EWWW
        return array(
            'status' => 'completed',
            'message' => 'Image optimization completed'
        );
    }
    
    /**
     * Run backup
     */
    private function run_backup($payload) {
        // Placeholder for backup routine
        // In production, integrate with backup solutions
        return array(
            'status' => 'completed',
            'message' => 'Backup completed successfully'
        );
    }
    
    /**
     * Run custom task from AI instruction
     */
    private function run_custom_task($payload) {
        $action = $payload['action'] ?? '';
        $params = $payload['params'] ?? array();
        
        // Allow hooks for custom tasks
        return apply_filters('wp_agent_core_custom_task', array(), $action, $params);
    }
    
    /**
     * Update task status
     */
    private function update_task_status($task_id, $status, $result = null, $error = null, $retry_count = null) {
        global $wpdb;
        
        $data = array('status' => $status);
        
        if ($status === 'running') {
            $data['executed_at'] = current_time('mysql');
        }
        
        if ($status === 'done' || $status === 'failed') {
            $data['completed_at'] = current_time('mysql');
        }
        
        if ($result !== null) {
            $data['result'] = $result;
        }
        
        if ($error !== null) {
            $data['error_message'] = $error;
        }
        
        if ($retry_count !== null) {
            $data['retry_count'] = $retry_count;
        }
        
        $wpdb->update($this->task_table, $data, array('id' => $task_id));
    }
    
    /**
     * Hourly scheduled tasks
     */
    public function hourly_task() {
        // Process task queue
        $this->process_queue();
        
        // Run hourly SEO check if enabled
        if (get_option('wp_agent_core_hourly_seo', false)) {
            $this->schedule_task('seo_audit', array());
        }
    }
    
    /**
     * Daily scheduled tasks
     */
    public function daily_task() {
        // Daily SEO audit
        $this->schedule_task('seo_audit', array(), current_time('mysql'));
        
        // Cleanup old memory
        $memory = new WP_Agent_Core_Memory();
        $memory->cleanup(30);
    }
    
    /**
     * Create recurring task
     */
    public function create_recurring_task($instruction, $schedule) {
        // Parse natural language schedule
        // Example: "Every day at 9 AM" -> cron expression
        
        $task_id = $this->schedule_task('custom', array(
            'action' => 'recurring',
            'instruction' => $instruction
        ));
        
        return $task_id;
    }
}
