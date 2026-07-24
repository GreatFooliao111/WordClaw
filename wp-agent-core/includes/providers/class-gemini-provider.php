<?php
/**
 * Google Gemini Provider
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Gemini_Provider implements WP_Agent_Core_Provider_Interface {
    
    private $api_key;
    private $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';
    
    public function __construct($api_key) {
        $this->api_key = $api_key;
    }
    
    public function chat($messages, $tools = array()) {
        // Convert messages to Gemini format
        $contents = array();
        $system_instruction = '';
        
        foreach ($messages as $msg) {
            if ($msg['role'] === 'system') {
                $system_instruction = $msg['content'];
            } else {
                $contents[] = array(
                    'role' => $msg['role'] === 'assistant' ? 'model' : 'user',
                    'parts' => array(array('text' => $msg['content']))
                );
            }
        }
        
        $body = array(
            'contents' => $contents,
            'generationConfig' => array(
                'temperature' => 0.7,
                'maxOutputTokens' => 4096
            )
        );
        
        if (!empty($system_instruction)) {
            $body['systemInstruction'] = array(
                'parts' => array(array('text' => $system_instruction))
            );
        }
        
        if (!empty($tools)) {
            $body['tools'] = array(
                array(
                    'functionDeclarations' => array_map(function($tool) {
                        return array(
                            'name' => $tool['function']['name'],
                            'description' => $tool['function']['description'],
                            'parameters' => $tool['function']['parameters']
                        );
                    }, $tools)
                )
            );
        }
        
        $response = wp_remote_post($this->api_url . '?key=' . $this->api_key, array(
            'headers' => array(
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
        
        $candidate = $result['candidates'][0]['content'] ?? null;
        
        if (!$candidate) {
            return array('content' => '', 'tool_calls' => null);
        }
        
        $content = '';
        $tool_calls = array();
        
        foreach ($candidate['parts'] ?? array() as $part) {
            if (isset($part['text'])) {
                $content .= $part['text'];
            } elseif (isset($part['functionCall'])) {
                $tool_calls[] = array(
                    'id' => uniqid(),
                    'name' => $part['functionCall']['name'],
                    'arguments' => json_encode($part['functionCall']['args'])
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
            $response = wp_remote_post($this->api_url . '?key=' . $this->api_key, array(
                'headers' => array(
                    'Content-Type' => 'application/json'
                ),
                'body' => json_encode(array(
                    'contents' => array(
                        array('role' => 'user', 'parts' => array(array('text' => 'Hello')))
                    )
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
