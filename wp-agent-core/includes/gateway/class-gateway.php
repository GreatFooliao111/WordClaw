<?php
/**
 * Gateway Class
 * 
 * Handles incoming requests from admin panel, REST API, and webhooks.
 * Validates, authenticates, and routes requests to the runtime engine.
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Gateway {
    
    /**
     * Rate limit transient key prefix
     */
    const RATE_LIMIT_PREFIX = 'wp_agent_rate_limit_';
    
    /**
     * Rate limit window in seconds (1 minute)
     */
    const RATE_LIMIT_WINDOW = 60;
    
    /**
     * Maximum requests per window
     */
    const RATE_LIMIT_MAX = 10;
    
    /**
     * Handle chat request from any source
     */
    public function handle_chat_request($request) {
        // Verify nonce for REST API requests
        if (!current_user_can('edit_posts')) {
            return array('success' => false, 'error' => __('Unauthorized', 'wp-agent-core'));
        }
        
        // Check rate limiting
        if (!$this->check_rate_limit()) {
            return array('success' => false, 'error' => __('Rate limit exceeded. Please try again later.', 'wp-agent-core'));
        }
        
        $message = sanitize_textarea_field($request->get_param('message'));
        $session_id = sanitize_text_field($request->get_param('session_id') ?? uniqid('session_'));
        $language = sanitize_text_field($request->get_param('language') ?? get_option('wp_agent_core_conversation_language', 'en'));
        
        if (empty($message)) {
            return array('success' => false, 'error' => __('Message cannot be empty', 'wp-agent-core'));
        }
        
        // Get runtime instance
        $runtime = new WP_Agent_Core_Runtime();
        
        // Process through runtime
        try {
            $response = $runtime->process_message($message, $session_id, $language);
            
            return array(
                'success' => true,
                'response' => $response['content'],
                'tool_calls' => $response['tool_calls'] ?? null,
                'session_id' => $session_id
            );
        } catch (Exception $e) {
            // Log error without exposing details
            error_log('WP Agent Core - Chat Error: ' . $e->getMessage());
            return array('success' => false, 'error' => __('An error occurred while processing your request.', 'wp-agent-core'));
        }
    }
    
    /**
     * Handle webhook request
     */
    public function handle_webhook($data) {
        // Validate webhook signature
        if (!$this->validate_webhook_signature($data)) {
            return array('success' => false, 'error' => 'Invalid signature');
        }
        
        // Check rate limiting
        if (!$this->check_rate_limit('webhook_' . ($data['source'] ?? 'unknown'))) {
            return array('success' => false, 'error' => 'Rate limit exceeded');
        }
        
        $message = sanitize_textarea_field($data['message'] ?? '');
        $session_id = sanitize_text_field($data['session_id'] ?? uniqid('webhook_'));
        
        if (empty($message)) {
            return array('success' => false, 'error' => 'Message cannot be empty');
        }
        
        try {
            $runtime = new WP_Agent_Core_Runtime();
            $response = $runtime->process_message($message, $session_id);
            
            return array(
                'success' => true,
                'response' => $response['content']
            );
        } catch (Exception $e) {
            error_log('WP Agent Core - Webhook Error: ' . $e->getMessage());
            return array('success' => false, 'error' => 'Internal server error');
        }
    }
    
    /**
     * Get tasks from queue
     */
    public function get_tasks($request) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'error' => __('Unauthorized', 'wp-agent-core'));
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'agent_tasks';
        
        $status = sanitize_text_field($request->get_param('status'));
        $limit = absint($request->get_param('limit') ?? 50);
        
        // Sanitize limit
        $limit = min($limit, 500);
        
        $where = $status ? $wpdb->prepare('WHERE status = %s', $status) : '';
        
        $tasks = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$table} {$where} ORDER BY scheduled_at DESC LIMIT %d",
                $limit
            ),
            ARRAY_A
        );
        
        return array('success' => true, 'tasks' => $tasks);
    }
    
    /**
     * Get memory entries
     */
    public function get_memory($request) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'error' => __('Unauthorized', 'wp-agent-core'));
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'agent_memory';
        
        $session_id = sanitize_text_field($request->get_param('session_id'));
        $limit = absint($request->get_param('limit') ?? 100);
        
        // Sanitize limit
        $limit = min($limit, 500);
        
        $where = $session_id ? $wpdb->prepare('WHERE session_id = %s', $session_id) : '';
        
        $entries = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$table} {$where} ORDER BY created_at DESC LIMIT %d",
                $limit
            ),
            ARRAY_A
        );
        
        return array('success' => true, 'memory' => $entries);
    }
    
    /**
     * Validate webhook signature using HMAC
     */
    private function validate_webhook_signature($data) {
        $secret = get_option('wp_agent_core_webhook_secret', '');
        
        if (empty($secret)) {
            // If no secret configured, allow all (for initial setup)
            return true;
        }
        
        // Check for signature in data or headers
        $provided_signature = $data['signature'] ?? ($_SERVER['HTTP_X_WP_AGENT_SIGNATURE'] ?? '');
        
        if (empty($provided_signature)) {
            return false;
        }
        
        // Create expected signature
        $payload = json_encode(array(
            'message' => $data['message'] ?? '',
            'session_id' => $data['session_id'] ?? '',
            'timestamp' => $data['timestamp'] ?? time()
        ));
        
        $expected_signature = hash_hmac('sha256', $payload, $secret);
        
        // Constant-time comparison
        return hash_equals($expected_signature, $provided_signature);
    }
    
    /**
     * Check rate limiting
     */
    private function check_rate_limit($identifier = 'default') {
        $key = self::RATE_LIMIT_PREFIX . $identifier;
        $count = get_transient($key);
        
        if ($count === false) {
            set_transient($key, 1, self::RATE_LIMIT_WINDOW);
            return true;
        }
        
        if ($count >= self::RATE_LIMIT_MAX) {
            return false;
        }
        
        set_transient($key, $count + 1, self::RATE_LIMIT_WINDOW);
        return true;
    }
}
