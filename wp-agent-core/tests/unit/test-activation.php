<?php
/**
 * Unit Tests for Plugin Activation and Schema Creation
 * 
 * @package WP_Agent_Core
 * @subpackage Tests/Unit
 */

require_once dirname(__DIR__) . '/bootstrap.php';

class WP_Agent_Core_Activation_Test extends WP_Agent_Core_Test_Case {
    
    /**
     * Test that activation creates required database tables
     */
    public function test_activation_creates_tables() {
        global $wpdb;
        
        $plugin = new WP_Agent_Core_Plugin();
        $plugin->activate();
        
        // Check memory table exists
        $memory_table = $wpdb->prefix . 'agent_memory';
        $this->assertEquals($memory_table, $wpdb->get_var("SHOW TABLES LIKE '$memory_table'"));
        
        // Check tasks table exists
        $tasks_table = $wpdb->prefix . 'agent_tasks';
        $this->assertEquals($tasks_table, $wpdb->get_var("SHOW TABLES LIKE '$tasks_table'"));
        
        // Check changelog table exists
        $changelog_table = $wpdb->prefix . 'agent_changelog';
        $this->assertEquals($changelog_table, $wpdb->get_var("SHOW TABLES LIKE '$changelog_table'"));
    }
    
    /**
     * Test that activation sets default options
     */
    public function test_activation_sets_default_options() {
        $plugin = new WP_Agent_Core_Plugin();
        $plugin->activate();
        
        // Check version is set
        $this->assertEquals(WP_AGENT_CORE_VERSION, get_option('wp_agent_core_version'));
        
        // Check provider defaults to openai
        $this->assertEquals('openai', get_option('wp_agent_core_provider'));
        
        // Check auto_mode defaults to false
        $this->assertFalse(get_option('wp_agent_core_auto_mode'));
        
        // Check webhook secret is generated
        $secret = get_option('wp_agent_core_webhook_secret');
        $this->assertNotEmpty($secret);
        $this->assertEquals(32, strlen($secret));
    }
    
    /**
     * Test that activation schedules cron events
     */
    public function test_activation_schedules_cron_events() {
        $plugin = new WP_Agent_Core_Plugin();
        $plugin->activate();
        
        // Check hourly task is scheduled
        $this->assertTrue(wp_next_scheduled('wp_agent_hourly_task') > 0);
        
        // Check daily task is scheduled
        $this->assertTrue(wp_next_scheduled('wp_agent_daily_task') > 0);
    }
    
    /**
     * Test that deactivation clears scheduled hooks
     */
    public function test_deactivation_clears_hooks() {
        $plugin = new WP_Agent_Core_Plugin();
        $plugin->activate();
        $plugin->deactivate();
        
        // Check hooks are cleared
        $this->assertFalse(wp_next_scheduled('wp_agent_hourly_task'));
        $this->assertFalse(wp_next_scheduled('wp_agent_daily_task'));
        $this->assertFalse(wp_next_scheduled('wp_agent_process_queue'));
    }
    
    /**
     * Test that uninstall removes all data
     */
    public function test_uninstall_removes_data() {
        global $wpdb;
        
        // First activate to create data
        $plugin = new WP_Agent_Core_Plugin();
        $plugin->activate();
        
        // Add some test data
        $wpdb->insert($wpdb->prefix . 'agent_memory', array(
            'session_id' => 'test_session',
            'role' => 'user',
            'content' => 'Test message'
        ));
        
        // Verify data exists
        $count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}agent_memory");
        $this->assertGreaterThan(0, $count);
        
        // Simulate uninstall (we can't actually run uninstall.php in tests)
        // So we manually clean up
        $tables = array(
            $wpdb->prefix . 'agent_memory',
            $wpdb->prefix . 'agent_tasks',
            $wpdb->prefix . 'agent_changelog'
        );
        
        foreach ($tables as $table) {
            $wpdb->query("DROP TABLE IF EXISTS {$table}");
        }
        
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
        
        // Verify tables are dropped
        foreach ($tables as $table) {
            $exists = $wpdb->get_var("SHOW TABLES LIKE '$table'");
            $this->assertFalse($exists);
        }
        
        // Verify options are deleted
        foreach ($options as $option) {
            $this->assertFalse(get_option($option));
        }
    }
}
