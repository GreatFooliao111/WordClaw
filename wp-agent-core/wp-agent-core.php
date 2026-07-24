<?php
/**
 * Plugin Name: WP Agent Core
 * Plugin URI: https://example.com/wp-agent-core
 * Description: A lightweight autonomous AI agent running inside WordPress for content management, Elementor editing, and site operations.
 * Version: 1.0.0
 * Author: WP Agent Core Team
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-agent-core
 * Domain Path: /languages
 * Requires PHP: 8.0
 * Requires at least: 6.0
 * Elementor Tested Up To: 3.18.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WP_AGENT_CORE_VERSION', '1.0.0');
define('WP_AGENT_CORE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WP_AGENT_CORE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WP_AGENT_CORE_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('WP_AGENT_CORE_MIN_PHP_VERSION', '8.0');
define('WP_AGENT_CORE_MIN_WP_VERSION', '6.0');

// Check minimum PHP version
if (version_compare(PHP_VERSION, WP_AGENT_CORE_MIN_PHP_VERSION, '<')) {
    add_action('admin_notices', function() {
        echo '<div class="notice notice-error"><p>' . sprintf(
            esc_html__('WP Agent Core requires PHP %s or higher. Your current version is %s.', 'wp-agent-core'),
            WP_AGENT_CORE_MIN_PHP_VERSION,
            PHP_VERSION
        ) . '</p></div>';
    });
    return;
}

// Check minimum WordPress version
if (version_compare(get_bloginfo('version'), WP_AGENT_CORE_MIN_WP_VERSION, '<')) {
    add_action('admin_notices', function() {
        echo '<div class="notice notice-error"><p>' . sprintf(
            esc_html__('WP Agent Core requires WordPress %s or higher. Your current version is %s.', 'wp-agent-core'),
            WP_AGENT_CORE_MIN_WP_VERSION,
            get_bloginfo('version')
        ) . '</p></div>';
    });
    return;
}

// Check OpenSSL extension
if (!extension_loaded('openssl')) {
    add_action('admin_notices', function() {
        echo '<div class="notice notice-error"><p>' . esc_html__('WP Agent Core requires the OpenSSL PHP extension for API key encryption.', 'wp-agent-core') . '</p></div>';
    });
    return;
}

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'WP_Agent_Core\\';
    $base_dir = WP_AGENT_CORE_PLUGIN_DIR . 'includes/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', strtolower($relative_class)) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Main plugin class
final class WP_Agent_Core {
    
    private static $instance = null;
    private $gateway = null;
    private $runtime = null;
    private $memory = null;
    private $cron = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->init_hooks();
        $this->load_dependencies();
    }
    
    private function init_hooks() {
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        add_action('init', array($this, 'load_textdomain'), 1);
        add_action('admin_menu', array($this, 'add_admin_menu'), 20);
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'), 10);
        add_action('rest_api_init', array($this, 'register_rest_routes'), 5);
        add_action('wp_ajax_wp_agent_chat', array($this, 'handle_ajax_chat'));
        add_action('wp_ajax_wp_agent_settings', array($this, 'handle_ajax_settings'));
    }
    
    private function load_dependencies() {
        // Load core classes
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/gateway/class-gateway.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/runtime/class-runtime.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/memory/class-memory.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/cron/class-cron.php';
        
        // Load skills
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/skills/class-skill-interface.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/skills/class-content-skill.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/skills/class-elementor-skill.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/skills/class-settings-skill.php';
        
        // Load providers
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/providers/class-provider-interface.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/providers/class-openai-provider.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/providers/class-anthropic-provider.php';
        require_once WP_AGENT_CORE_PLUGIN_DIR . 'includes/providers/class-gemini-provider.php';
        
        // Initialize components
        $this->memory = new WP_Agent_Core_Memory();
        $this->gateway = new WP_Agent_Core_Gateway();
        $this->runtime = new WP_Agent_Core_Runtime($this->memory);
        $this->cron = new WP_Agent_Core_Cron();
    }
    
    public function activate() {
        global $wpdb;
        
        // Check database permissions
        if (!$this->check_database_permissions()) {
            deactivate_plugins(WP_AGENT_CORE_PLUGIN_BASENAME);
            wp_die(esc_html__('WP Agent Core requires database CREATE TABLE permissions. Please contact your hosting provider.', 'wp-agent-core'));
        }
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Create memory table with version tracking
        $table_name = $wpdb->prefix . 'agent_memory';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            session_id varchar(64) DEFAULT '',
            role varchar(20) NOT NULL,
            content longtext NOT NULL,
            tool_calls longtext DEFAULT NULL,
            metadata longtext DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY session_id (session_id),
            KEY created_at (created_at)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        // Create task queue table
        $task_table = $wpdb->prefix . 'agent_tasks';
        $task_sql = "CREATE TABLE $task_table (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            task_type varchar(50) NOT NULL,
            status varchar(20) DEFAULT 'pending',
            payload longtext NOT NULL,
            result longtext DEFAULT NULL,
            error_message text DEFAULT NULL,
            retry_count int(3) DEFAULT 0,
            scheduled_at datetime DEFAULT CURRENT_TIMESTAMP,
            executed_at datetime DEFAULT NULL,
            completed_at datetime DEFAULT NULL,
            PRIMARY KEY (id),
            KEY status (status),
            KEY scheduled_at (scheduled_at)
        ) $charset_collate;";
        
        dbDelta($task_sql);
        
        // Create change log table
        $log_table = $wpdb->prefix . 'agent_changelog';
        $log_sql = "CREATE TABLE $log_table (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            action_type varchar(50) NOT NULL,
            object_type varchar(50) DEFAULT '',
            object_id bigint(20) DEFAULT 0,
            previous_state longtext DEFAULT NULL,
            new_state longtext DEFAULT NULL,
            user_id bigint(20) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY object_type (object_type),
            KEY object_id (object_id),
            KEY created_at (created_at)
        ) $charset_collate;";
        
        dbDelta($log_sql);
        
        // Set default options
        add_option('wp_agent_core_version', WP_AGENT_CORE_VERSION);
        add_option('wp_agent_core_api_key', '');
        add_option('wp_agent_core_provider', 'openai');
        add_option('wp_agent_core_auto_mode', false);
        add_option('wp_agent_core_language', get_locale());
        add_option('wp_agent_core_conversation_language', 'en');
        add_option('wp_agent_core_hourly_seo', false);
        add_option('wp_agent_core_webhook_secret', wp_generate_password(32, false));
        
        // Schedule cron events
        if (!wp_next_scheduled('wp_agent_hourly_task')) {
            wp_schedule_event(time(), 'hourly', 'wp_agent_hourly_task');
        }
        if (!wp_next_scheduled('wp_agent_daily_task')) {
            wp_schedule_event(time(), 'daily', 'wp_agent_daily_task');
        }
        
        // Set installed timestamp
        add_option('wp_agent_core_installed_at', current_time('mysql'));
    }
    
    /**
     * Check if we have sufficient database permissions
     */
    private function check_database_permissions() {
        global $wpdb;
        return $wpdb->has_cap('create_tables');
    }
    
    public function deactivate() {
        // Clear scheduled hooks
        wp_clear_scheduled_hook('wp_agent_hourly_task');
        wp_clear_scheduled_hook('wp_agent_daily_task');
        wp_clear_scheduled_hook('wp_agent_process_queue');
        
        // Clear transients
        delete_transient('wp_agent_rate_limit');
        delete_transient('wp_agent_connection_test');
        
        // Note: Do not delete data on deactivation - only on uninstall
    }
    
    public function load_textdomain() {
        load_plugin_textdomain('wp-agent-core', false, dirname(WP_AGENT_CORE_PLUGIN_BASENAME) . '/languages');
    }
    
    public function add_admin_menu() {
        add_menu_page(
            __('WP Agent Core', 'wp-agent-core'),
            __('AI Agent', 'wp-agent-core'),
            'manage_options',
            'wp-agent-core',
            array($this, 'render_admin_page'),
            'dashicons-robot',
            3
        );
        
        add_submenu_page(
            'wp-agent-core',
            __('Settings', 'wp-agent-core'),
            __('Settings', 'wp-agent-core'),
            'manage_options',
            'wp-agent-core',
            array($this, 'render_admin_page')
        );
        
        add_submenu_page(
            'wp-agent-core',
            __('Chat', 'wp-agent-core'),
            __('Chat', 'wp-agent-core'),
            'edit_posts',
            'wp-agent-chat',
            array($this, 'render_chat_page')
        );
        
        add_submenu_page(
            'wp-agent-core',
            __('Logs & Memory', 'wp-agent-core'),
            __('Logs & Memory', 'wp-agent-core'),
            'manage_options',
            'wp-agent-logs',
            array($this, 'render_logs_page')
        );
    }
    
    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'wp-agent') === false) {
            return;
        }
        
        wp_enqueue_style(
            'wp-agent-core-admin',
            WP_AGENT_CORE_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            WP_AGENT_CORE_VERSION
        );
        
        wp_enqueue_script(
            'wp-agent-core-admin',
            WP_AGENT_CORE_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            WP_AGENT_CORE_VERSION,
            true
        );
        
        wp_localize_script('wp-agent-core-admin', 'wpAgentCore', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wp_agent_nonce'),
            'i18n' => array(
                'sending' => __('Sending...', 'wp-agent-core'),
                'error' => __('Error occurred', 'wp-agent-core'),
                'success' => __('Success', 'wp-agent-core'),
            )
        ));
    }
    
    public function register_rest_routes() {
        register_rest_route('wp-agent/v1', '/chat', array(
            'methods' => 'POST',
            'callback' => array($this->gateway, 'handle_chat_request'),
            'permission_callback' => function() {
                return current_user_can('edit_posts');
            }
        ));
        
        register_rest_route('wp-agent/v1', '/tasks', array(
            'methods' => 'GET',
            'callback' => array($this->gateway, 'get_tasks'),
            'permission_callback' => function() {
                return current_user_can('manage_options');
            }
        ));
        
        register_rest_route('wp-agent/v1', '/memory', array(
            'methods' => 'GET',
            'callback' => array($this->gateway, 'get_memory'),
            'permission_callback' => function() {
                return current_user_can('manage_options');
            }
        ));
        
        // Webhook endpoint for external integrations
        register_rest_route('wp-agent/v1', '/webhook', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_webhook_endpoint'),
            'permission_callback' => '__return_true' // Signature validation happens in callback
        ));
    }
    
    /**
     * Handle webhook REST endpoint
     */
    public function handle_webhook_endpoint($request) {
        $data = $request->get_json_params();
        
        if (!is_array($data)) {
            return new WP_Error('invalid_json', __('Invalid JSON payload', 'wp-agent-core'), array('status' => 400));
        }
        
        $result = $this->gateway->handle_webhook($data);
        
        if (isset($result['success']) && !$result['success']) {
            return new WP_Error('webhook_error', $result['error'], array('status' => 401));
        }
        
        return rest_ensure_response($result);
    }
    
    public function handle_ajax_chat() {
        check_ajax_referer('wp_agent_nonce', 'nonce');
        
        if (!current_user_can('edit_posts')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'wp-agent-core')));
        }
        
        $message = sanitize_textarea_field($_POST['message'] ?? '');
        $session_id = sanitize_text_field($_POST['session_id'] ?? uniqid('session_'));
        
        if (empty($message)) {
            wp_send_json_error(array('message' => __('Message cannot be empty', 'wp-agent-core')));
        }
        
        try {
            // Mock request object for gateway
            $mock_request = new class($message, $session_id) {
                private $message;
                private $session_id;
                
                public function __construct($message, $session_id) {
                    $this->message = $message;
                    $this->session_id = $session_id;
                }
                
                public function get_param($key) {
                    switch ($key) {
                        case 'message': return $this->message;
                        case 'session_id': return $this->session_id;
                        default: return null;
                    }
                }
            };
            
            $result = $this->gateway->handle_chat_request($mock_request);
            
            if (isset($result['success']) && $result['success']) {
                wp_send_json_success($result);
            } else {
                wp_send_json_error(array('message' => $result['error'] ?? __('An error occurred', 'wp-agent-core')));
            }
        } catch (Exception $e) {
            error_log('WP Agent Core - AJAX Chat Error: ' . $e->getMessage());
            wp_send_json_error(array('message' => __('An error occurred while processing your request.', 'wp-agent-core')));
        }
    }
    
    public function handle_ajax_settings() {
        check_ajax_referer('wp_agent_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'wp-agent-core')));
        }
        
        $api_key = sanitize_text_field($_POST['api_key'] ?? '');
        $provider = sanitize_text_field($_POST['provider'] ?? 'openai');
        $auto_mode = isset($_POST['auto_mode']) ? (bool)$_POST['auto_mode'] : false;
        $language = sanitize_text_field($_POST['language'] ?? get_locale());
        $conversation_language = sanitize_text_field($_POST['conversation_language'] ?? 'en');
        
        // Encrypt API key
        if (!empty($api_key)) {
            $encrypted_key = $this->encrypt_api_key($api_key);
            update_option('wp_agent_core_api_key', $encrypted_key);
        }
        
        update_option('wp_agent_core_provider', $provider);
        update_option('wp_agent_core_auto_mode', $auto_mode);
        update_option('wp_agent_core_language', $language);
        update_option('wp_agent_core_conversation_language', $conversation_language);
        
        // Test connection
        $test_result = $this->test_api_connection($api_key, $provider);
        
        wp_send_json_success(array(
            'message' => $test_result ? __('Settings saved successfully', 'wp-agent-core') : __('Settings saved but connection test failed', 'wp-agent-core'),
            'connection_ok' => $test_result
        ));
    }
    
    private function encrypt_api_key($key) {
        $auth_key = defined('AUTH_KEY') ? AUTH_KEY : wp_salt('auth');
        return base64_encode(openssl_encrypt($key, 'aes-256-cbc', hash('sha256', $auth_key, true), 0, str_repeat(chr(0), 16)));
    }
    
    public function decrypt_api_key($encrypted_key) {
        $auth_key = defined('AUTH_KEY') ? AUTH_KEY : wp_salt('auth');
        return openssl_decrypt(base64_decode($encrypted_key), 'aes-256-cbc', hash('sha256', $auth_key, true), 0, str_repeat(chr(0), 16));
    }
    
    private function test_api_connection($api_key, $provider) {
        try {
            switch ($provider) {
                case 'anthropic':
                    $provider_instance = new WP_Agent_Core_Anthropic_Provider($api_key);
                    break;
                case 'gemini':
                    $provider_instance = new WP_Agent_Core_Gemini_Provider($api_key);
                    break;
                default:
                    $provider_instance = new WP_Agent_Core_OpenAI_Provider($api_key);
            }
            
            return $provider_instance->test_connection();
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function render_admin_page() {
        include WP_AGENT_CORE_PLUGIN_DIR . 'templates/admin-settings.php';
    }
    
    public function render_chat_page() {
        include WP_AGENT_CORE_PLUGIN_DIR . 'templates/admin-chat.php';
    }
    
    public function render_logs_page() {
        include WP_AGENT_CORE_PLUGIN_DIR . 'templates/admin-logs.php';
    }
}

// Initialize plugin
function wp_agent_core_init() {
    return WP_Agent_Core::get_instance();
}

$GLOBALS['wp_agent_core'] = wp_agent_core_init();
