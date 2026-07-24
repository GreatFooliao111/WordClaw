<?php
/**
 * WP Agent Core - PHPUnit Test Bootstrap
 * 
 * This file sets up the testing environment for WP Agent Core.
 * 
 * @package WP_Agent_Core
 * @subpackage Tests
 */

// Define test constants
define('WP_AGENT_CORE_TESTING', true);
define('WP_AGENT_CORE_TEST_DIR', dirname(__DIR__));

// WordPress test configuration
if (!defined('WP_TESTS_DIR')) {
    // Try common locations for WordPress test suite
    $test_locations = array(
        '/tmp/wordpress-tests-lib',
        '/var/www/wordpress-tests-lib',
        getenv('WP_TESTS_DIR') ?: false,
    );
    
    foreach ($test_locations as $location) {
        if ($location && file_exists($location . '/includes/bootstrap.php')) {
            define('WP_TESTS_DIR', $location);
            break;
        }
    }
}

if (!defined('WP_TESTS_DIR')) {
    echo "WordPress test suite not found. Please install it:\n";
    echo "git clone https://github.com/WordPress/wordpress-develop.git /tmp/wordpress-develop\n";
    echo "Then set WP_TESTS_DIR environment variable.\n";
    exit(1);
}

// Load WordPress test bootstrap
require_once WP_TESTS_DIR . '/includes/bootstrap.php';

// Load plugin
require_once WP_AGENT_CORE_TEST_DIR . '/wp-agent-core.php';

/**
 * Mock AI Provider for deterministic testing
 */
class WP_Agent_Core_Mock_Provider implements WP_Agent_Core_Provider_Interface {
    
    private $response_queue = array();
    private $call_count = 0;
    
    public function set_responses($responses) {
        $this->response_queue = $responses;
    }
    
    public function chat($messages, $tools = array()) {
        $this->call_count++;
        
        if (!empty($this->response_queue)) {
            return array_shift($this->response_queue);
        }
        
        // Default mock response
        return array(
            'content' => 'This is a mock AI response.',
            'role' => 'assistant',
            'tool_calls' => null
        );
    }
    
    public function test_connection() {
        return true;
    }
    
    public function get_call_count() {
        return $this->call_count;
    }
}

/**
 * Base test case for WP Agent Core tests
 */
abstract class WP_Agent_Core_Test_Case extends WP_UnitTestCase {
    
    protected $admin_user_id;
    protected $editor_user_id;
    protected $subscriber_user_id;
    
    public function setUp(): void {
        parent::setUp();
        
        // Create test users
        $this->admin_user_id = $this->factory->user->create(array('role' => 'administrator'));
        $this->editor_user_id = $this->factory->user->create(array('role' => 'editor'));
        $this->subscriber_user_id = $this->factory->user->create(array('role' => 'subscriber'));
        
        // Set current user to admin by default
        wp_set_current_user($this->admin_user_id);
    }
    
    public function tearDown(): void {
        // Clean up
        wp_delete_user($this->admin_user_id);
        wp_delete_user($this->editor_user_id);
        wp_delete_user($this->subscriber_user_id);
        
        parent::tearDown();
    }
    
    /**
     * Create a mock REST request
     */
    protected function create_mock_request($params = array()) {
        return new class($params) {
            private $params;
            
            public function __construct($params) {
                $this->params = $params;
            }
            
            public function get_param($key) {
                return $this->params[$key] ?? null;
            }
        };
    }
    
    /**
     * Assert that a WP_Error was returned
     */
    protected function assertWPError($result, $message = '') {
        $this->assertTrue(is_wp_error($result), $message);
    }
    
    /**
     * Assert that result indicates success
     */
    protected function assertSuccess($result, $message = '') {
        $this->assertTrue(isset($result['success']) && $result['success'], $message);
    }
}
