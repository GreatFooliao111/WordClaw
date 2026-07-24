<?php
/**
 * OpenAI Provider
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_OpenAI_Provider implements WP_Agent_Core_Provider_Interface {
    
    private $api_key;
    private $api_url = 'https://api.openai.com/v1/chat/completions';
    private $model = 'gpt-4o-mini';
    
    public function __construct($api_key) {
        $this->api_key = $api_key;
    }
    
    public function chat($messages, $tools = array()) {
        $body = array(
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.7
        );
        
        if (!empty($tools)) {
            $body['tools'] = $tools;
            $body['tool_choice'] = 'auto';
        }
        
        $response = wp_remote_post($this->api_url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $this->api_key,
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
        
        $choice = $result['choices'][0]['message'];
        
        $output = array(
            'content' => $choice['content'] ?? '',
            'role' => $choice['role'] ?? 'assistant'
        );
        
        if (isset($choice['tool_calls'])) {
            $output['tool_calls'] = array_map(function($tc) {
                return array(
                    'id' => $tc['id'],
                    'name' => $tc['function']['name'],
                    'arguments' => $tc['function']['arguments']
                );
            }, $choice['tool_calls']);
        }
        
        return $output;
    }
    
    public function test_connection() {
        try {
            $response = wp_remote_post($this->api_url, array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . $this->api_key,
                    'Content-Type' => 'application/json'
                ),
                'body' => json_encode(array(
                    'model' => $this->model,
                    'messages' => array(array('role' => 'user', 'content' => 'Hello'))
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
