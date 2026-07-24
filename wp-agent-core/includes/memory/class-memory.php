<?php
/**
 * Memory Class
 * 
 * Stores interactions, decisions, and execution results.
 * Supports semantic search and context compaction.
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Memory {
    
    private $table_name;
    
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'agent_memory';
    }
    
    /**
     * Add entry to memory
     */
    public function add_entry($session_id, $role, $content, $tool_calls = null, $metadata = null) {
        global $wpdb;
        
        $wpdb->insert($this->table_name, array(
            'session_id' => $session_id,
            'role' => $role,
            'content' => $content,
            'tool_calls' => $tool_calls ? json_encode($tool_calls) : null,
            'metadata' => $metadata ? json_encode($metadata) : null
        ));
        
        return $wpdb->insert_id;
    }
    
    /**
     * Get session history
     */
    public function get_session_history($session_id, $limit = 20) {
        global $wpdb;
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE session_id = %s ORDER BY created_at ASC LIMIT %d",
            $session_id,
            $limit
        ), ARRAY_A);
        
        $messages = array();
        foreach ($results as $row) {
            $message = array(
                'role' => $row['role'],
                'content' => $row['content']
            );
            
            if ($row['tool_calls']) {
                $message['tool_calls'] = json_decode($row['tool_calls'], true);
            }
            
            $messages[] = $message;
        }
        
        return $messages;
    }
    
    /**
     * Search memory by keyword
     */
    public function search($query, $limit = 10) {
        global $wpdb;
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE content LIKE %s ORDER BY created_at DESC LIMIT %d",
            '%' . $wpdb->esc_like($query) . '%',
            $limit
        ), ARRAY_A);
        
        return $results;
    }
    
    /**
     * Get similar entries using basic pattern matching
     * (In production, this would use embeddings)
     */
    public function get_similar($text, $limit = 5) {
        // Extract keywords from text
        $keywords = array_filter(explode(' ', strtolower($text)));
        $keywords = array_slice($keywords, 0, 5);
        
        global $wpdb;
        
        $conditions = array();
        foreach ($keywords as $keyword) {
            $conditions[] = $wpdb->prepare("content LIKE %s", '%' . $wpdb->esc_like($keyword) . '%');
        }
        
        $where_clause = implode(' OR ', $conditions);
        
        $results = $wpdb->get_results(
            "SELECT * FROM {$this->table_name} WHERE {$where_clause} ORDER BY created_at DESC LIMIT {$limit}",
            ARRAY_A
        );
        
        return $results;
    }
    
    /**
     * Compact context by summarizing old messages
     */
    public function compact_context($session_id, $keep_last = 10) {
        $history = $this->get_session_history($session_id, 100);
        
        if (count($history) <= $keep_last) {
            return $history;
        }
        
        // Keep only the last N messages
        return array_slice($history, -$keep_last);
    }
    
    /**
     * Get conversation patterns/learnings
     */
    public function get_patterns($session_id = null) {
        global $wpdb;
        
        $where = $session_id ? $wpdb->prepare('WHERE session_id = %s', $session_id) : '';
        
        // Find frequently used tools
        $tool_stats = $wpdb->get_results("
            SELECT 
                JSON_EXTRACT(tool_calls, '$[*].name') as tools,
                COUNT(*) as count
            FROM {$this->table_name}
            {$where}
            AND tool_calls IS NOT NULL
            GROUP BY tools
            ORDER BY count DESC
            LIMIT 10
        ", ARRAY_A);
        
        return array(
            'tool_usage' => $tool_stats,
            'total_conversations' => $this->get_session_count()
        );
    }
    
    /**
     * Get session count
     */
    public function get_session_count() {
        global $wpdb;
        
        return $wpdb->get_var("SELECT COUNT(DISTINCT session_id) FROM {$this->table_name}");
    }
    
    /**
     * Clear old memory entries
     */
    public function cleanup($days_old = 30) {
        global $wpdb;
        
        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$this->table_name} WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
            $days_old
        ));
    }
}
