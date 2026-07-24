/**
 * WP Agent Core - Admin JavaScript
 */

(function($) {
    'use strict';
    
    // Settings Form Handler
    $('#wp-agent-settings-form').on('submit', function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $submitBtn = $form.find('input[type="submit"]');
        var originalText = $submitBtn.val();
        
        $submitBtn.prop('disabled', true).val(wpAgentCore.i18n.sending + '...');
        
        $.ajax({
            url: wpAgentCore.ajaxUrl,
            type: 'POST',
            data: {
                action: 'wp_agent_settings',
                nonce: wpAgentCore.nonce,
                api_key: $form.find('#api_key').val(),
                provider: $form.find('#provider').val(),
                auto_mode: $form.find('#auto_mode').is(':checked') ? 1 : 0,
                language: $form.find('#language').val(),
                conversation_language: $form.find('#conversation_language').val()
            },
            success: function(response) {
                if (response.success) {
                    alert(response.data.message);
                    if (response.data.connection_ok) {
                        $submitBtn.val(wpAgentCore.i18n.success);
                    } else {
                        $submitBtn.val('⚠️ ' + wpAgentCore.i18n.error);
                    }
                } else {
                    alert(response.data.message || wpAgentCore.i18n.error);
                    $submitBtn.val(originalText);
                }
            },
            error: function() {
                alert(wpAgentCore.i18n.error);
                $submitBtn.val(originalText);
            },
            complete: function() {
                setTimeout(function() {
                    $submitBtn.prop('disabled', false).val(originalText);
                }, 2000);
            }
        });
    });
    
    // Chat Form Handler
    $('#wp-agent-chat-form').on('submit', function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $input = $form.find('#wp-agent-message-input');
        var message = $input.val().trim();
        
        if (!message) return;
        
        var sessionId = $form.find('input[name="session_id"]').val();
        
        // Add user message to chat
        appendMessage(message, 'user');
        $input.val('');
        
        // Show loading indicator
        var loadingId = showLoading();
        
        // Send to server
        $.ajax({
            url: wpAgentCore.ajaxUrl,
            type: 'POST',
            data: {
                action: 'wp_agent_chat',
                nonce: wpAgentCore.nonce,
                message: message,
                session_id: sessionId
            },
            success: function(response) {
                removeLoading(loadingId);
                
                if (response.success) {
                    appendMessage(response.data.response, 'assistant');
                    
                    // Scroll to bottom
                    scrollToBottom();
                } else {
                    appendMessage('❌ ' + (response.data.message || wpAgentCore.i18n.error), 'system');
                }
            },
            error: function() {
                removeLoading(loadingId);
                appendMessage('❌ ' + wpAgentCore.i18n.error, 'system');
            }
        });
    });
    
    // Suggestion Chips
    $('.wp-agent-chip').on('click', function() {
        var message = $(this).data('message');
        $('#wp-agent-message-input').val(message).focus();
    });
    
    // Tab Navigation
    $('.wp-agent-tab').on('click', function() {
        var tabId = $(this).data('tab');
        
        // Update active tab
        $('.wp-agent-tab').removeClass('active');
        $(this).addClass('active');
        
        // Show corresponding content
        $('.wp-agent-tab-content').removeClass('active');
        $('#tab-' + tabId).addClass('active');
    });
    
    // Helper Functions
    function appendMessage(content, role) {
        var $messages = $('#wp-agent-chat-messages');
        var messageHtml = '<div class="wp-agent-message ' + role + '">' +
            '<div class="wp-agent-message-content">' + escapeHtml(content) + '</div>' +
            '</div>';
        
        $messages.append(messageHtml);
        scrollToBottom();
    }
    
    function showLoading() {
        var id = 'loading-' + Date.now();
        var $messages = $('#wp-agent-chat-messages');
        var loadingHtml = '<div class="wp-agent-message assistant" id="' + id + '">' +
            '<div class="wp-agent-message-content"><span class="wp-agent-loading"></span></div>' +
            '</div>';
        
        $messages.append(loadingHtml);
        scrollToBottom();
        
        return id;
    }
    
    function removeLoading(id) {
        $('#' + id).remove();
    }
    
    function scrollToBottom() {
        var $messages = $('#wp-agent-chat-messages');
        $messages.scrollTop($messages[0].scrollHeight);
    }
    
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Auto-detect RTL for Persian
    if (wpAgentCore.conversationLanguage === 'fa') {
        $('body').addClass('rtl');
        $('html').attr('dir', 'rtl');
    }
    
})(jQuery);
