<?php
/**
 * Unit Tests for REST API Permission Enforcement
 * 
 * @package WP_Agent_Core
 * @subpackage Tests/Unit
 */

require_once dirname(__DIR__) . '/bootstrap.php';

class WP_Agent_Core_REST_Permissions_Test extends WP_Agent_Core_Test_Case {
    
    /**
     * Test that chat endpoint requires edit_posts capability
     */
    public function test_chat_endpoint_requires_edit_posts() {
        // Set current user to subscriber (no edit_posts)
        wp_set_current_user($this->subscriber_user_id);
        
        $request = new WP_REST_Request('POST', '/wp-agent/v1/chat');
        $request->set_param('message', 'Test message');
        
        $response = rest_do_request($request);
        
        // Should return 403 Forbidden
        $this->assertEquals(403, $response->get_status());
    }
    
    /**
     * Test that chat endpoint allows editors
     */
    public function test_chat_endpoint_allows_editor() {
        wp_set_current_user($this->editor_user_id);
        
        $request = new WP_REST_Request('POST', '/wp-agent/v1/chat');
        $request->set_param('message', 'Test message');
        
        $response = rest_do_request($request);
        
        // Should not return 403 (may return other errors for empty API key, etc.)
        $this->assertNotEquals(403, $response->get_status());
    }
    
    /**
     * Test that tasks endpoint requires manage_options capability
     */
    public function test_tasks_endpoint_requires_manage_options() {
        wp_set_current_user($this->editor_user_id);
        
        $request = new WP_REST_Request('GET', '/wp-agent/v1/tasks');
        $response = rest_do_request($request);
        
        // Should return 403 Forbidden
        $this->assertEquals(403, $response->get_status());
    }
    
    /**
     * Test that tasks endpoint allows administrators
     */
    public function test_tasks_endpoint_allows_admin() {
        wp_set_current_user($this->admin_user_id);
        
        $request = new WP_REST_Request('GET', '/wp-agent/v1/tasks');
        $response = rest_do_request($request);
        
        // Should not return 403
        $this->assertNotEquals(403, $response->get_status());
    }
    
    /**
     * Test that memory endpoint requires manage_options capability
     */
    public function test_memory_endpoint_requires_manage_options() {
        wp_set_current_user($this->editor_user_id);
        
        $request = new WP_REST_Request('GET', '/wp-agent/v1/memory');
        $response = rest_do_request($request);
        
        // Should return 403 Forbidden
        $this->assertEquals(403, $response->get_status());
    }
    
    /**
     * Test that webhook endpoint validates signature
     */
    public function test_webhook_endpoint_validates_signature() {
        // Webhook should reject requests without valid signature
        $request = new WP_REST_Request('POST', '/wp-agent/v1/webhook');
        $request->set_header('Content-Type', 'application/json');
        $request->set_body(json_encode(array(
            'message' => 'Test webhook message',
            'session_id' => 'test_session'
        )));
        
        $response = rest_do_request($request);
        
        // Should return 401 if signature validation fails
        // Note: This depends on whether a secret is configured
        $secret = get_option('wp_agent_core_webhook_secret');
        
        if (!empty($secret)) {
            // With secret configured, should require valid signature
            $this->assertEquals(401, $response->get_status());
        } else {
            // Without secret, may allow request through
            $this->assertTrue(in_array($response->get_status(), array(200, 400)));
        }
    }
    
    /**
     * Test that webhook with valid signature succeeds
     */
    public function test_webhook_with_valid_signature() {
        $secret = get_option('wp_agent_core_webhook_secret', 'test_secret');
        
        if (empty($secret)) {
            update_option('wp_agent_core_webhook_secret', 'test_secret');
            $secret = 'test_secret';
        }
        
        $payload = json_encode(array(
            'message' => 'Test webhook message',
            'session_id' => 'test_session',
            'timestamp' => time()
        ));
        
        $signature = hash_hmac('sha256', $payload, $secret);
        
        $request = new WP_REST_Request('POST', '/wp-agent/v1/webhook');
        $request->set_header('Content-Type', 'application/json');
        $request->set_header('X-WP-Agent-Signature', $signature);
        $request->set_body($payload);
        
        $response = rest_do_request($request);
        
        // Should not return 401 (may return other errors for missing API key)
        $this->assertNotEquals(401, $response->get_status());
    }
}
