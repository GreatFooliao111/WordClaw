<?php
/**
 * Content Management Skill
 * 
 * Handles create, edit, delete, and optimize posts, pages, categories, tags, metadata, and SEO fields.
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Content_Skill implements WP_Agent_Core_Skill_Interface {
    
    public function get_name() {
        return 'content';
    }
    
    public function get_description() {
        return __('Content management: create, edit, delete, and optimize posts, pages, categories, tags, metadata, and SEO fields', 'wp-agent-core');
    }
    
    public function get_tools() {
        return array(
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'create_post',
                    'description' => 'Create a new post or page',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'title' => array('type' => 'string', 'description' => 'Post title'),
                            'content' => array('type' => 'string', 'description' => 'Post content'),
                            'status' => array('type' => 'string', 'enum' => array('draft', 'publish', 'pending', 'future'), 'description' => 'Post status'),
                            'post_type' => array('type' => 'string', 'enum' => array('post', 'page'), 'description' => 'Post type'),
                            'categories' => array('type' => 'array', 'items' => array('type' => 'integer'), 'description' => 'Category IDs'),
                            'tags' => array('type' => 'array', 'items' => array('type' => 'string'), 'description' => 'Tag names'),
                            'meta_title' => array('type' => 'string', 'description' => 'SEO meta title'),
                            'meta_description' => array('type' => 'string', 'description' => 'SEO meta description')
                        ),
                        'required' => array('title', 'content', 'post_type')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'update_post',
                    'description' => 'Update an existing post or page',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'id' => array('type' => 'integer', 'description' => 'Post ID'),
                            'title' => array('type' => 'string', 'description' => 'New title'),
                            'content' => array('type' => 'string', 'description' => 'New content'),
                            'status' => array('type' => 'string', 'enum' => array('draft', 'publish', 'pending', 'future'), 'description' => 'New status'),
                            'meta_title' => array('type' => 'string', 'description' => 'New SEO meta title'),
                            'meta_description' => array('type' => 'string', 'description' => 'New SEO meta description')
                        ),
                        'required' => array('id')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'delete_post',
                    'description' => 'Delete a post or page (high-risk operation)',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'id' => array('type' => 'integer', 'description' => 'Post ID to delete'),
                            'force' => array('type' => 'boolean', 'description' => 'Force delete (skip trash)')
                        ),
                        'required' => array('id')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'get_posts',
                    'description' => 'Retrieve posts with filters',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'post_type' => array('type' => 'string', 'description' => 'Post type'),
                            'status' => array('type' => 'string', 'description' => 'Post status'),
                            'category' => array('type' => 'integer', 'description' => 'Category ID'),
                            'limit' => array('type' => 'integer', 'description' => 'Number of posts to retrieve'),
                            'search' => array('type' => 'string', 'description' => 'Search term')
                        )
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'optimize_content',
                    'description' => 'Optimize content for SEO and readability',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'id' => array('type' => 'integer', 'description' => 'Post ID to optimize'),
                            'focus_keyword' => array('type' => 'string', 'description' => 'Focus keyword for SEO'),
                            'improve_readability' => array('type' => 'boolean', 'description' => 'Improve readability score')
                        ),
                        'required' => array('id')
                    )
                )
            )
        );
    }
    
    public function has_tool($tool_name) {
        $tools = array('create_post', 'update_post', 'delete_post', 'get_posts', 'optimize_content');
        return in_array($tool_name, $tools);
    }
    
    public function execute($tool_name, $arguments) {
        switch ($tool_name) {
            case 'create_post':
                return $this->create_post($arguments);
            case 'update_post':
                return $this->update_post($arguments);
            case 'delete_post':
                return $this->delete_post($arguments);
            case 'get_posts':
                return $this->get_posts($arguments);
            case 'optimize_content':
                return $this->optimize_content($arguments);
            default:
                return array('error' => 'Unknown tool: ' . $tool_name);
        }
    }
    
    private function create_post($args) {
        $post_data = array(
            'post_title' => $args['title'],
            'post_content' => $args['content'],
            'post_status' => $args['status'] ?? 'draft',
            'post_type' => $args['post_type'] ?? 'post'
        );
        
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            return array('success' => false, 'error' => $post_id->get_error_message());
        }
        
        // Set categories
        if (!empty($args['categories'])) {
            wp_set_post_categories($post_id, $args['categories']);
        }
        
        // Set tags
        if (!empty($args['tags'])) {
            wp_set_post_tags($post_id, $args['tags']);
        }
        
        // Set SEO meta
        if (!empty($args['meta_title'])) {
            update_post_meta($post_id, '_yoast_wpseo_title', sanitize_text_field($args['meta_title']));
        }
        
        if (!empty($args['meta_description'])) {
            update_post_meta($post_id, '_yoast_wpseo_metadesc', sanitize_textarea_field($args['meta_description']));
        }
        
        // Log change
        $this->log_change('create', 'post', $post_id, null, $post_data);
        
        return array(
            'success' => true,
            'post_id' => $post_id,
            'url' => get_permalink($post_id),
            'message' => sprintf(__('Post "%s" created successfully', 'wp-agent-core'), $args['title'])
        );
    }
    
    private function update_post($args) {
        $post_id = $args['id'];
        $old_post = get_post($post_id);
        
        if (!$old_post) {
            return array('success' => false, 'error' => __('Post not found', 'wp-agent-core'));
        }
        
        $post_data = array('ID' => $post_id);
        
        if (isset($args['title'])) {
            $post_data['post_title'] = $args['title'];
        }
        
        if (isset($args['content'])) {
            $post_data['post_content'] = $args['content'];
        }
        
        if (isset($args['status'])) {
            $post_data['post_status'] = $args['status'];
        }
        
        $result = wp_update_post($post_data, true);
        
        if (is_wp_error($result)) {
            return array('success' => false, 'error' => $result->get_error_message());
        }
        
        // Update SEO meta
        if (isset($args['meta_title'])) {
            update_post_meta($post_id, '_yoast_wpseo_title', sanitize_text_field($args['meta_title']));
        }
        
        if (isset($args['meta_description'])) {
            update_post_meta($post_id, '_yoast_wpseo_metadesc', sanitize_textarea_field($args['meta_description']));
        }
        
        // Log change
        $this->log_change('update', 'post', $post_id, $old_post, $post_data);
        
        return array(
            'success' => true,
            'post_id' => $post_id,
            'url' => get_permalink($post_id),
            'message' => __('Post updated successfully', 'wp-agent-core')
        );
    }
    
    private function delete_post($args) {
        $post_id = $args['id'];
        $force = $args['force'] ?? false;
        
        $post = get_post($post_id);
        if (!$post) {
            return array('success' => false, 'error' => __('Post not found', 'wp-agent-core'));
        }
        
        // Store old state for rollback
        $old_state = array(
            'post' => (array)$post,
            'meta' => get_post_meta($post_id)
        );
        
        $result = wp_delete_post($post_id, $force);
        
        if (!$result) {
            return array('success' => false, 'error' => __('Failed to delete post', 'wp-agent-core'));
        }
        
        // Log change
        $this->log_change('delete', 'post', $post_id, $old_state, null);
        
        return array(
            'success' => true,
            'message' => __('Post deleted successfully', 'wp-agent-core')
        );
    }
    
    private function get_posts($args) {
        $query_args = array(
            'post_type' => $args['post_type'] ?? 'post',
            'posts_per_page' => $args['limit'] ?? 10,
            'post_status' => $args['status'] ?? 'publish'
        );
        
        if (!empty($args['category'])) {
            $query_args['cat'] = $args['category'];
        }
        
        if (!empty($args['search'])) {
            $query_args['s'] = $args['search'];
        }
        
        $posts = get_posts($query_args);
        
        $result = array();
        foreach ($posts as $post) {
            $result[] = array(
                'id' => $post->ID,
                'title' => $post->post_title,
                'status' => $post->post_status,
                'date' => $post->post_date,
                'url' => get_permalink($post->ID)
            );
        }
        
        return array('success' => true, 'posts' => $result, 'count' => count($result));
    }
    
    private function optimize_content($args) {
        $post_id = $args['id'];
        $post = get_post($post_id);
        
        if (!$post) {
            return array('success' => false, 'error' => __('Post not found', 'wp-agent-core'));
        }
        
        $suggestions = array();
        
        // Check title length
        $title_length = strlen($post->post_title);
        if ($title_length < 30 || $title_length > 60) {
            $suggestions[] = __('Consider adjusting title length to 30-60 characters for better SEO', 'wp-agent-core');
        }
        
        // Check content length
        $content_length = str_word_count($post->post_content);
        if ($content_length < 300) {
            $suggestions[] = __('Consider expanding content to at least 300 words', 'wp-agent-core');
        }
        
        // Check for focus keyword
        if (!empty($args['focus_keyword'])) {
            $keyword = strtolower($args['focus_keyword']);
            $in_title = stripos($post->post_title, $keyword) !== false;
            $in_content = stripos($post->post_content, $keyword) !== false;
            
            if (!$in_title) {
                $suggestions[] = sprintf(__('Add focus keyword "%s" to the title', 'wp-agent-core'), $keyword);
            }
            
            if (!$in_content) {
                $suggestions[] = sprintf(__('Add focus keyword "%s" to the content', 'wp-agent-core'), $keyword);
            }
        }
        
        // Improve readability suggestions
        if (!empty($args['improve_readability'])) {
            $suggestions[] = __('Use shorter paragraphs and more subheadings', 'wp-agent-core');
            $suggestions[] = __('Add bullet points or numbered lists where appropriate', 'wp-agent-core');
        }
        
        return array(
            'success' => true,
            'post_id' => $post_id,
            'suggestions' => $suggestions,
            'score' => max(0, 100 - count($suggestions) * 15)
        );
    }
    
    private function log_change($action, $type, $id, $old, $new) {
        global $wpdb;
        $table = $wpdb->prefix . 'agent_changelog';
        
        $wpdb->insert($table, array(
            'action_type' => $action . '_' . $type,
            'object_type' => $type,
            'object_id' => $id,
            'previous_state' => $old ? json_encode($old) : null,
            'new_state' => $new ? json_encode($new) : null,
            'user_id' => get_current_user_id()
        ));
    }
}
