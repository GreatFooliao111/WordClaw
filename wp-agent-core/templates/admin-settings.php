<?php
/**
 * Admin Settings Template
 */

if (!defined('ABSPATH')) {
    exit;
}

$api_key = get_option('wp_agent_core_api_key', '');
$provider = get_option('wp_agent_core_provider', 'openai');
$auto_mode = get_option('wp_agent_core_auto_mode', false);
$language = get_option('wp_agent_core_language', get_locale());
$conversation_language = get_option('wp_agent_core_conversation_language', 'en');
?>

<div class="wrap wp-agent-core-settings">
    <h1><?php echo esc_html__('WP Agent Core Settings', 'wp-agent-core'); ?></h1>
    
    <div class="wp-agent-card">
        <h2><?php echo esc_html__('AI Configuration', 'wp-agent-core'); ?></h2>
        
        <form id="wp-agent-settings-form" method="post">
            <?php wp_nonce_field('wp_agent_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="api_key"><?php echo esc_html__('API Key', 'wp-agent-core'); ?></label>
                    </th>
                    <td>
                        <input type="password" 
                               id="api_key" 
                               name="api_key" 
                               class="regular-text" 
                               value="<?php echo esc_attr($api_key); ?>"
                               placeholder="sk-..." />
                        <p class="description">
                            <?php echo esc_html__('Enter your AI provider API key. It will be encrypted before storage.', 'wp-agent-core'); ?>
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="provider"><?php echo esc_html__('AI Provider', 'wp-agent-core'); ?></label>
                    </th>
                    <td>
                        <select id="provider" name="provider">
                            <option value="openai" <?php selected($provider, 'openai'); ?>>OpenAI (GPT-4, GPT-4o)</option>
                            <option value="anthropic" <?php selected($provider, 'anthropic'); ?>>Anthropic (Claude)</option>
                            <option value="gemini" <?php selected($provider, 'gemini'); ?>>Google Gemini</option>
                        </select>
                        <p class="description">
                            <?php echo esc_html__('Select your preferred AI provider.', 'wp-agent-core'); ?>
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="auto_mode"><?php echo esc_html__('Auto Mode', 'wp-agent-core'); ?></label>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" 
                                   id="auto_mode" 
                                   name="auto_mode" 
                                   value="1" 
                                   <?php checked($auto_mode, true); ?> />
                            <?php echo esc_html__('Enable automatic execution without approval', 'wp-agent-core'); ?>
                        </label>
                        <p class="description">
                            <?php echo esc_html__('When enabled, the agent will execute high-risk operations automatically. Use with caution.', 'wp-agent-core'); ?>
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="language"><?php echo esc_html__('Admin Language', 'wp-agent-core'); ?></label>
                    </th>
                    <td>
                        <select id="language" name="language">
                            <option value="en_US" <?php selected($language, 'en_US'); ?>><?php echo esc_html__('English', 'wp-agent-core'); ?></option>
                            <option value="zh_CN" <?php selected($language, 'zh_CN'); ?>><?php echo esc_html__('中文 (Chinese)', 'wp-agent-core'); ?></option>
                            <option value="fa_IR" <?php selected($language, 'fa_IR'); ?>><?php echo esc_html__('فارسی (Persian)', 'wp-agent-core'); ?></option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="conversation_language"><?php echo esc_html__('Conversation Language', 'wp-agent-core'); ?></label>
                    </th>
                    <td>
                        <select id="conversation_language" name="conversation_language">
                            <option value="en" <?php selected($conversation_language, 'en'); ?>><?php echo esc_html__('English', 'wp-agent-core'); ?></option>
                            <option value="zh" <?php selected($conversation_language, 'zh'); ?>><?php echo esc_html__('中文 (Chinese)', 'wp-agent-core'); ?></option>
                            <option value="fa" <?php selected($conversation_language, 'fa'); ?>><?php echo esc_html__('فارسی (Persian)', 'wp-agent-core'); ?></option>
                        </select>
                        <p class="description">
                            <?php echo esc_html__('Language the agent uses when responding to you.', 'wp-agent-core'); ?>
                        </p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(__('Save Settings', 'wp-agent-core')); ?>
        </form>
    </div>
    
    <div class="wp-agent-card">
        <h2><?php echo esc_html__('Quick Start Guide', 'wp-agent-core'); ?></h2>
        <ol>
            <li><?php echo esc_html__('Enter your AI API key above', 'wp-agent-core'); ?></li>
            <li><?php echo esc_html__('Select your preferred provider', 'wp-agent-core'); ?></li>
            <li><?php echo esc_html__('Click "Save Settings" to test the connection', 'wp-agent-core'); ?></li>
            <li><?php echo esc_html__('Navigate to "Chat" to start interacting with the agent', 'wp-agent-core'); ?></li>
        </ol>
    </div>
    
    <div class="wp-agent-card">
        <h2><?php echo esc_html__('Available Skills', 'wp-agent-core'); ?></h2>
        <ul>
            <li><strong><?php echo esc_html__('Content Management', 'wp-agent-core'); ?></strong> - <?php echo esc_html__('Create, edit, and optimize posts and pages', 'wp-agent-core'); ?></li>
            <li><strong><?php echo esc_html__('Elementor Integration', 'wp-agent-core'); ?></strong> - <?php echo esc_html__('Build and edit pages with Elementor', 'wp-agent-core'); ?></li>
            <li><strong><?php echo esc_html__('Site Settings', 'wp-agent-core'); ?></strong> - <?php echo esc_html__('Manage menus, widgets, and general settings', 'wp-agent-core'); ?></li>
        </ul>
    </div>
</div>
