<?php
/**
 * Anthropic Provider
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Anthropic_Provider implements WP_Agent_Core_Provider_Interface {
    
    private $api_key;
    private $api_url = 'https://api.anthropic.com/v1/messages';
    private $model = 'claude-3-haiku-20240307';
    
    public function __construct($api_key) {
        $this->api_key = $api_key;
    }
    
    public function chat($messages, $tools = array()) {
        // Convert OpenAI format to Anthropic format
        $system_message = '';
        $anthropic_messages = array();
        
        foreach ($messages as $msg) {
            if ($msg['role'] === 'system') {
                $system_message = $msg['content'];
            } else {
                $anthropic_messages[] = array(
                    'role' => $msg['role'] === 'assistant' ? 'assistant' : 'user',
                    'content' => $msg['content']
                );
            }
        }
        
        $body = array(
            'model' => $this->model,
            'max_tokens' => 4096,
            'system' => $system_message,
            'messages' => $anthropic_messages
        );
        
        if (!empty($tools)) {
            $body['tools'] = array_map(function($tool) {
                return array(
                    'name' => $tool['function']['name'],
                    'description' => $tool['function']['description'],
                    'input_schema' => $tool['function']['parameters']
                );
            }, $tools);
        }
        
        $response = wp_remote_post($this->api_url, array(
            'headers' => array(
                'x-api-key' => $this->api_key,
                'anthropic-version' => '2023-06-01',
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode($body),
            'timeout' => 60
        ));
        
        if (is_wp_error($response)) {
            throw new Exception($response->get_error_message());
        }
        
        $result = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($result['error'])) {
            throw new Exception($result['error']['message']);
        }
        
        $content = '';
        $tool_calls = array();
        
        foreach ($result['content'] ?? array() as $item) {
            if ($item['type'] === 'text') {
                $content .= $item['text'];
            } elseif ($item['type'] === 'tool_use') {
                $tool_calls[] = array(
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'arguments' => json_encode($item['input'])
                );
            }
        }
        
        return array(
            'content' => $content,
            'tool_calls' => !empty($tool_calls) ? $tool_calls : null
        );
    }
    
    public function test_connection() {
        try {
            $response = wp_remote_post($this->api_url, array(
                'headers' => array(
                    'x-api-key' => $this->api_key,
                    'anthropic-version' => '2023-06-01',
                    'Content-Type' => 'application/json'
                ),
                'body' => json_encode(array(
                    'model' => $this->model,
                    'max_tokens' => 10,
                    'messages' => array(array('role' => 'user', 'content' => 'Hi'))
                )),
                'timeout' => 10
            ));
            
            if (is_wp_error($response)) {
                return false;
            }
            
            $result = json_decode(wp_remote_retrieve_body($response), true);
            return !isset($result['error']);
        } catch (Exception $e) {
            return false;
        }
    }
}
