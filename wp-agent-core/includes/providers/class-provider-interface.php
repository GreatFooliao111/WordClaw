<?php
/**
 * AI Provider Interface
 */

if (!defined('ABSPATH')) {
    exit;
}

interface WP_Agent_Core_Provider_Interface {
    
    public function chat($messages, $tools = array());
    
    public function test_connection();
}
