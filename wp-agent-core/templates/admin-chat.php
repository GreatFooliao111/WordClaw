<?php
/**
 * Admin Chat Template
 */

if (!defined('ABSPATH')) {
    exit;
}

$session_id = uniqid('chat_');
?>

<div class="wrap wp-agent-chat-page">
    <h1><?php echo esc_html__('WP Agent Core - Chat', 'wp-agent-core'); ?></h1>
    
    <div class="wp-agent-chat-container">
        <div class="wp-agent-chat-messages" id="wp-agent-chat-messages">
            <div class="wp-agent-message system">
                <div class="wp-agent-message-content">
                    <?php echo esc_html__('Hello! I\'m your WP Agent Core assistant. How can I help you today?', 'wp-agent-core'); ?>
                </div>
            </div>
        </div>
        
        <div class="wp-agent-chat-input">
            <form id="wp-agent-chat-form">
                <?php wp_nonce_field('wp_agent_nonce'); ?>
                <input type="hidden" name="session_id" value="<?php echo esc_attr($session_id); ?>" />
                
                <textarea 
                    id="wp-agent-message-input" 
                    name="message" 
                    placeholder="<?php echo esc_attr__('Type your message... (e.g., "Create a new blog post about WordPress tips")', 'wp-agent-core'); ?>"
                    rows="3"></textarea>
                
                <button type="submit" id="wp-agent-send-btn" class="button button-primary">
                    <?php echo esc_html__('Send', 'wp-agent-core'); ?>
                </button>
            </form>
        </div>
    </div>
    
    <div class="wp-agent-suggestions">
        <h3><?php echo esc_html__('Try these examples:', 'wp-agent-core'); ?></h3>
        <div class="wp-agent-suggestion-chips">
            <span class="wp-agent-chip" data-message="<?php echo esc_attr__('Create a new blog post about AI trends', 'wp-agent-core'); ?>">📝 <?php echo esc_html__('Create a blog post', 'wp-agent-core'); ?></span>
            <span class="wp-agent-chip" data-message="<?php echo esc_attr__('Show me my recent posts', 'wp-agent-core'); ?>">📋 <?php echo esc_html__('Show recent posts', 'wp-agent-core'); ?></span>
            <span class="wp-agent-chip" data-message="<?php echo esc_attr__('What is my site status?', 'wp-agent-core'); ?>">📊 <?php echo esc_html__('Site status', 'wp-agent-core'); ?></span>
            <span class="wp-agent-chip" data-message="<?php echo esc_attr__('Optimize my latest post for SEO', 'wp-agent-core'); ?>">🔍 <?php echo esc_html__('SEO optimization', 'wp-agent-core'); ?></span>
        </div>
    </div>
</div>
