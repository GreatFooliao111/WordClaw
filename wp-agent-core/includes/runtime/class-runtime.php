<?php
/**
 * Agent Runtime Class
 * 
 * Runs the decision-making loop that builds system prompts,
 * sends to AI model, receives response, selects tools, executes, and validates.
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Runtime {
    
    private $memory;
    private $provider;
    private $skills = array();
    private $max_iterations = 10;
    
    public function __construct($memory = null) {
        $this->memory = $memory ?? new WP_Agent_Core_Memory();
        $this->initialize_provider();
        $this->load_skills();
    }
    
    /**
     * Initialize AI provider based on settings
     */
    private function initialize_provider() {
        $provider_name = get_option('wp_agent_core_provider', 'openai');
        $encrypted_key = get_option('wp_agent_core_api_key', '');
        
        if (empty($encrypted_key)) {
            throw new Exception(__('API key not configured', 'wp-agent-core'));
        }
        
        $main = WP_Agent_Core::get_instance();
        $api_key = $main->decrypt_api_key($encrypted_key);
        
        switch ($provider_name) {
            case 'anthropic':
                $this->provider = new WP_Agent_Core_Anthropic_Provider($api_key);
                break;
            case 'gemini':
                $this->provider = new WP_Agent_Core_Gemini_Provider($api_key);
                break;
            default:
                $this->provider = new WP_Agent_Core_OpenAI_Provider($api_key);
        }
    }
    
    /**
     * Load available skills
     */
    private function load_skills() {
        $this->skills = array(
            'content' => new WP_Agent_Core_Content_Skill(),
            'elementor' => new WP_Agent_Core_Elementor_Skill(),
            'settings' => new WP_Agent_Core_Settings_Skill()
        );
        
        // Allow third-party to register skills
        $this->skills = apply_filters('wp_agent_core_skills', $this->skills);
    }
    
    /**
     * Process a message through the agent loop
     */
    public function process_message($message, $session_id, $language = 'en') {
        // Store user message in memory
        $this->memory->add_entry($session_id, 'user', $message);
        
        // Build system prompt with context
        $system_prompt = $this->build_system_prompt($language);
        
        // Get conversation history
        $history = $this->memory->get_session_history($session_id, 20);
        
        // Build messages array
        $messages = array_merge(
            array(array('role' => 'system', 'content' => $system_prompt)),
            $history
        );
        
        // Add current message
        $messages[] = array('role' => 'user', 'content' => $message);
        
        // Run agent loop
        $iteration = 0;
        $tool_calls = array();
        $final_response = '';
        
        while ($iteration < $this->max_iterations) {
            $iteration++;
            
            // Call AI model
            $response = $this->provider->chat($messages, $this->get_available_tools());
            
            // Check for tool calls
            if (isset($response['tool_calls']) && !empty($response['tool_calls'])) {
                foreach ($response['tool_calls'] as $tool_call) {
                    $result = $this->execute_tool($tool_call, $session_id);
                    $tool_calls[] = array(
                        'tool' => $tool_call['name'],
                        'result' => $result
                    );
                    
                    // Add assistant message with tool call
                    $messages[] = array(
                        'role' => 'assistant',
                        'content' => null,
                        'tool_calls' => array($tool_call)
                    );
                    
                    // Add tool result
                    $messages[] = array(
                        'role' => 'tool',
                        'tool_call_id' => $tool_call['id'],
                        'content' => json_encode($result)
                    );
                }
                
                // Continue loop to get final response
                continue;
            }
            
            // No tool calls, we have final response
            $final_response = $response['content'];
            break;
        }
        
        // Store assistant response in memory
        $this->memory->add_entry($session_id, 'assistant', $final_response, $tool_calls);
        
        return array(
            'content' => $final_response,
            'tool_calls' => $tool_calls,
            'iterations' => $iteration
        );
    }
    
    /**
     * Build system prompt with site profile and context
     */
    private function build_system_prompt($language = 'en') {
        $site_profile = $this->get_site_profile();
        $available_skills = $this->get_skills_description();
        
        $prompts = array(
            'en' => array(
                'role' => "You are WP Agent Core, an autonomous AI operator embedded in WordPress. You help users manage content, edit pages with Elementor, configure settings, and perform site operations safely.",
                'capabilities' => "You have access to these skills: {$available_skills}",
                'profile' => "Site Profile: " . json_encode($site_profile),
                'instructions' => "Always validate actions before execution. For high-risk operations (deleting content, changing users, editing core files), request confirmation unless auto mode is enabled. Provide clear, concise responses.",
                'language' => "Respond in the same language as the user's message. Support English, Chinese (中文), and Persian (فارسی) natively."
            ),
            'zh' => array(
                'role' => "你是 WP Agent Core，一个嵌入 WordPress 的自主 AI 操作员。你帮助用户管理内容、使用 Elementor 编辑页面、配置设置和执行站点操作。",
                'capabilities' => "你可以使用以下技能：{$available_skills}",
                'profile' => "站点配置文件：" . json_encode($site_profile),
                'instructions' => "执行前始终验证操作。对于高风险操作（删除内容、更改用户、编辑核心文件），除非启用自动模式，否则请求确认。提供清晰简洁的响应。",
                'language' => "使用与用户消息相同的语言回复。原生支持英语、中文和波斯语。"
            ),
            'fa' => array(
                'role' => "شما WP Agent Core هستید، یک عامل هوش مصنوعی خودمختار که در وردپرس تعبیه شده است. شما به کاربران در مدیریت محتوا، ویرایش صفحات با المنتور، پیکربندی تنظیمات و انجام عملیات سایت کمک می‌کنید.",
                'capabilities' => "شما به این مهارت‌ها دسترسی دارید: {$available_skills}",
                'profile' => "پروفایل سایت: " . json_encode($site_profile),
                'instructions' => "همیشه قبل از اجرا اقدامات را اعتبارسنجی کنید. برای عملیات پرخطر (حذف محتوا، تغییر کاربران، ویرایش فایل‌های اصلی)، مگر اینکه حالت خودکار فعال باشد، تأیید بخواهید. پاسخ‌های واضح و مختصر ارائه دهید.",
                'language' => "به همان زبانی که پیام کاربر است پاسخ دهید. از انگلیسی، چینی و فارسی به صورت بومی پشتیبانی می‌کنید."
            )
        );
        
        $prompt_set = $prompts[$language] ?? $prompts['en'];
        
        return implode("\n\n", array_values($prompt_set));
    }
    
    /**
     * Get site profile summary
     */
    private function get_site_profile() {
        return array(
            'site_name' => get_bloginfo('name'),
            'site_url' => get_site_url(),
            'active_theme' => wp_get_theme()->get('Name'),
            'elementor_active' => defined('ELEMENTOR_VERSION'),
            'woocommerce_active' => class_exists('WooCommerce'),
            'post_count' => wp_count_posts('post')->publish ?? 0,
            'page_count' => wp_count_posts('page')->publish ?? 0,
            'user_count' => count_users()['total_users'],
            'language' => get_locale(),
            'timezone' => get_option('timezone_string')
        );
    }
    
    /**
     * Get skills description for prompt
     */
    private function get_skills_description() {
        $descriptions = array();
        foreach ($this->skills as $key => $skill) {
            $descriptions[] = $skill->get_description();
        }
        return implode('; ', $descriptions);
    }
    
    /**
     * Get available tools schema
     */
    private function get_available_tools() {
        $tools = array();
        foreach ($this->skills as $skill) {
            $tools = array_merge($tools, $skill->get_tools());
        }
        return $tools;
    }
    
    /**
     * Execute a tool/skill
     */
    private function execute_tool($tool_call, $session_id) {
        $tool_name = $tool_call['name'];
        $arguments = json_decode($tool_call['arguments'], true);
        
        // Find the skill that owns this tool
        foreach ($this->skills as $skill) {
            if ($skill->has_tool($tool_name)) {
                // Check capabilities and security
                if (!$this->validate_tool_execution($tool_name, $arguments)) {
                    return array('error' => __('Permission denied or validation failed', 'wp-agent-core'));
                }
                
                // Execute with approval gate for high-risk operations
                if ($this->is_high_risk($tool_name) && !$this->check_auto_mode()) {
                    return array(
                        'requires_approval' => true,
                        'tool' => $tool_name,
                        'arguments' => $arguments,
                        'message' => __('This action requires approval. Enable auto mode or confirm manually.', 'wp-agent-core')
                    );
                }
                
                // Log before execution
                $this->log_action('before', $tool_name, $arguments);
                
                // Execute
                $result = $skill->execute($tool_name, $arguments);
                
                // Log after execution
                $this->log_action('after', $tool_name, $result);
                
                return $result;
            }
        }
        
        return array('error' => sprintf(__('Tool "%s" not found', 'wp-agent-core'), $tool_name));
    }
    
    /**
     * Validate tool execution permissions
     */
    private function validate_tool_execution($tool_name, $arguments) {
        // Verify nonce
        if (!wp_verify_nonce($_REQUEST['_wpnonce'] ?? '', 'wp_agent_nonce')) {
            // For REST API calls, nonce might not be present
            // Check user capability instead
        }
        
        // Check user capabilities based on operation type
        if (in_array($tool_name, array('delete_post', 'delete_page', 'update_user'))) {
            return current_user_can('delete_posts');
        }
        
        if (in_array($tool_name, array('install_plugin', 'activate_plugin', 'update_theme'))) {
            return current_user_can('install_plugins') || current_user_can('update_core');
        }
        
        return current_user_can('edit_posts');
    }
    
    /**
     * Check if operation is high-risk
     */
    private function is_high_risk($tool_name) {
        $high_risk = array(
            'delete_post',
            'delete_page',
            'delete_user',
            'update_user_role',
            'delete_plugin',
            'delete_theme',
            'update_core_settings'
        );
        
        return in_array($tool_name, $high_risk);
    }
    
    /**
     * Check if auto mode is enabled
     */
    private function check_auto_mode() {
        return get_option('wp_agent_core_auto_mode', false);
    }
    
    /**
     * Log action to changelog
     */
    private function log_action($phase, $tool_name, $data) {
        global $wpdb;
        $table = $wpdb->prefix . 'agent_changelog';
        
        $wpdb->insert($table, array(
            'action_type' => $tool_name,
            'object_type' => $phase,
            'previous_state' => $phase === 'before' ? null : json_encode($data),
            'new_state' => $phase === 'after' ? json_encode($data) : null,
            'user_id' => get_current_user_id()
        ));
    }
}
