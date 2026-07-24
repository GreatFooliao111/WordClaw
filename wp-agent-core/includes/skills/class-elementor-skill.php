<?php
/**
 * Elementor Management Skill
 * 
 * Handles create and edit templates, widgets, sections, and styles using Elementor-compatible JSON structures.
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Elementor_Skill implements WP_Agent_Core_Skill_Interface {
    
    public function get_name() {
        return 'elementor';
    }
    
    public function get_description() {
        return __('Elementor management: create and edit templates, widgets, sections, and styles using Elementor-compatible JSON structures', 'wp-agent-core');
    }
    
    public function get_tools() {
        return array(
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'create_elementor_template',
                    'description' => 'Create a new Elementor template',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'title' => array('type' => 'string', 'description' => 'Template title'),
                            'type' => array('type' => 'string', 'enum' => array('page', 'section', 'header', 'footer', 'popup'), 'description' => 'Template type'),
                            'content' => array('type' => 'object', 'description' => 'Elementor JSON content structure')
                        ),
                        'required' => array('title', 'type')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'update_elementor_page',
                    'description' => 'Update an existing page with Elementor content',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'page_id' => array('type' => 'integer', 'description' => 'Page ID to update'),
                            'content' => array('type' => 'object', 'description' => 'Elementor JSON content structure'),
                            'sections' => array('type' => 'array', 'description' => 'Array of sections to add/update')
                        ),
                        'required' => array('page_id')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'add_elementor_section',
                    'description' => 'Add a section to an Elementor page',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'page_id' => array('type' => 'integer', 'description' => 'Page ID'),
                            'section_type' => array('type' => 'string', 'description' => 'Section type (hero, features, testimonial, etc.)'),
                            'widgets' => array('type' => 'array', 'description' => 'Widgets to include in the section'),
                            'style' => array('type' => 'object', 'description' => 'Style settings for the section'}
                        ),
                        'required' => array('page_id', 'section_type')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'get_elementor_templates',
                    'description' => 'Retrieve Elementor templates',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'type' => array('type' => 'string', 'description' => 'Filter by template type'),
                            'limit' => array('type' => 'integer', 'description' => 'Number of templates to retrieve')
                        )
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'duplicate_elementor_page',
                    'description' => 'Duplicate an existing Elementor page',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'source_page_id' => array('type' => 'integer', 'description' => 'Source page ID to duplicate'),
                            'new_title' => array('type' => 'string', 'description' => 'Title for the duplicated page')
                        ),
                        'required' => array('source_page_id')
                    )
                )
            )
        );
    }
    
    public function has_tool($tool_name) {
        $tools = array('create_elementor_template', 'update_elementor_page', 'add_elementor_section', 'get_elementor_templates', 'duplicate_elementor_page');
        return in_array($tool_name, $tools);
    }
    
    public function execute($tool_name, $arguments) {
        // Check if Elementor is active
        if (!defined('ELEMENTOR_VERSION')) {
            return array('success' => false, 'error' => __('Elementor plugin is not active', 'wp-agent-core'));
        }
        
        switch ($tool_name) {
            case 'create_elementor_template':
                return $this->create_template($arguments);
            case 'update_elementor_page':
                return $this->update_page($arguments);
            case 'add_elementor_section':
                return $this->add_section($arguments);
            case 'get_elementor_templates':
                return $this->get_templates($arguments);
            case 'duplicate_elementor_page':
                return $this->duplicate_page($arguments);
            default:
                return array('error' => 'Unknown tool: ' . $tool_name);
        }
    }
    
    private function create_template($args) {
        $template_data = array(
            'post_title' => $args['title'],
            'post_status' => 'publish',
            'post_type' => 'elementor_library'
        );
        
        $template_id = wp_insert_post($template_data);
        
        if (is_wp_error($template_id)) {
            return array('success' => false, 'error' => $template_id->get_error_message());
        }
        
        // Set template type
        update_post_meta($template_id, '_elementor_template_type', $args['type'] ?? 'page');
        
        // Set Elementor data
        if (!empty($args['content'])) {
            update_post_meta($template_id, '_elementor_data', json_encode($args['content']));
        }
        
        // Log change
        $this->log_change('create', 'elementor_template', $template_id, null, $template_data);
        
        return array(
            'success' => true,
            'template_id' => $template_id,
            'message' => sprintf(__('Elementor template "%s" created successfully', 'wp-agent-core'), $args['title'])
        );
    }
    
    private function update_page($args) {
        $page_id = $args['page_id'];
        $page = get_post($page_id);
        
        if (!$page) {
            return array('success' => false, 'error' => __('Page not found', 'wp-agent-core'));
        }
        
        $old_data = get_post_meta($page_id, '_elementor_data', true);
        
        // Update Elementor data
        if (!empty($args['content'])) {
            update_post_meta($page_id, '_elementor_data', json_encode($args['content']));
        }
        
        // Add/update sections
        if (!empty($args['sections'])) {
            $this->process_sections($page_id, $args['sections']);
        }
        
        // Regenerate CSS
        \Elementor\Plugin::$instance->files_manager->clear_cache();
        
        // Log change
        $this->log_change('update', 'elementor_page', $page_id, $old_data, $args['content']);
        
        return array(
            'success' => true,
            'page_id' => $page_id,
            'url' => get_permalink($page_id),
            'message' => __('Elementor page updated successfully', 'wp-agent-core')
        );
    }
    
    private function add_section($args) {
        $page_id = $args['page_id'];
        $page = get_post($page_id);
        
        if (!$page) {
            return array('success' => false, 'error' => __('Page not found', 'wp-agent-core'));
        }
        
        // Get current Elementor data
        $current_data = get_post_meta($page_id, '_elementor_data', true);
        $current_data = !empty($current_data) ? json_decode($current_data, true) : array();
        
        // Create section based on type
        $section = $this->create_section_by_type($args['section_type'], $args['widgets'] ?? array(), $args['style'] ?? array());
        
        // Add section to data
        $current_data[] = $section;
        
        // Save updated data
        update_post_meta($page_id, '_elementor_data', json_encode($current_data));
        
        // Regenerate CSS
        \Elementor\Plugin::$instance->files_manager->clear_cache();
        
        return array(
            'success' => true,
            'page_id' => $page_id,
            'section_type' => $args['section_type'],
            'message' => sprintf(__('Section "%s" added successfully', 'wp-agent-core'), $args['section_type'])
        );
    }
    
    private function create_section_by_type($type, $widgets = array(), $style = array()) {
        // Pre-built section templates
        $templates = array(
            'hero' => array(
                'id' => uniqid(),
                'elType' => 'section',
                'settings' => array_merge(array(
                    'structure' => '20',
                    'height' => 'min-height',
                    'custom_height' => 500
                ), $style),
                'elements' => array(
                    array(
                        'id' => uniqid(),
                        'elType' => 'column',
                        'elements' => array(
                            array(
                                'id' => uniqid(),
                                'elType' => 'widget',
                                'widgetType' => 'heading',
                                'settings' => array(
                                    'title' => __('Hero Section Title', 'wp-agent-core'),
                                    'align' => 'center'
                                )
                            ),
                            array(
                                'id' => uniqid(),
                                'elType' => 'widget',
                                'widgetType' => 'button',
                                'settings' => array(
                                    'text' => __('Call to Action', 'wp-agent-core'),
                                    'align' => 'center'
                                )
                            )
                        )
                    )
                )
            ),
            'features' => array(
                'id' => uniqid(),
                'elType' => 'section',
                'settings' => array_merge(array('structure' => '30'), $style),
                'elements' => array()
            ),
            'testimonial' => array(
                'id' => uniqid(),
                'elType' => 'section',
                'settings' => array_merge(array('structure' => '20'), $style),
                'elements' => array(
                    array(
                        'id' => uniqid(),
                        'elType' => 'column',
                        'elements' => array(
                            array(
                                'id' => uniqid(),
                                'elType' => 'widget',
                                'widgetType' => 'testimonial',
                                'settings' => array(
                                    'testimonial_content' => __('Great product!', 'wp-agent-core'),
                                    'testimonial_name' => __('Happy Customer', 'wp-agent-core')
                                )
                            )
                        )
                    )
                )
            )
        );
        
        return $templates[$type] ?? $templates['hero'];
    }
    
    private function process_sections($page_id, $sections) {
        $current_data = get_post_meta($page_id, '_elementor_data', true);
        $current_data = !empty($current_data) ? json_decode($current_data, true) : array();
        
        foreach ($sections as $section) {
            $current_data[] = $section;
        }
        
        update_post_meta($page_id, '_elementor_data', json_encode($current_data));
    }
    
    private function get_templates($args) {
        $query_args = array(
            'post_type' => 'elementor_library',
            'posts_per_page' => $args['limit'] ?? 10,
            'post_status' => 'publish'
        );
        
        if (!empty($args['type'])) {
            $query_args['meta_query'] = array(
                array(
                    'key' => '_elementor_template_type',
                    'value' => $args['type']
                )
            );
        }
        
        $templates = get_posts($query_args);
        
        $result = array();
        foreach ($templates as $template) {
            $result[] = array(
                'id' => $template->ID,
                'title' => $template->post_title,
                'type' => get_post_meta($template->ID, '_elementor_template_type', true),
                'date' => $template->post_date
            );
        }
        
        return array('success' => true, 'templates' => $result, 'count' => count($result));
    }
    
    private function duplicate_page($args) {
        $source_id = $args['source_page_id'];
        $source = get_post($source_id);
        
        if (!$source) {
            return array('success' => false, 'error' => __('Source page not found', 'wp-agent-core'));
        }
        
        $new_title = $args['new_title'] ?? sprintf(__('%s (Copy)', 'wp-agent-core'), $source->post_title);
        
        // Create new post
        $new_post = array(
            'post_title' => $new_title,
            'post_content' => $source->post_content,
            'post_status' => 'draft',
            'post_type' => $source->post_type
        );
        
        $new_id = wp_insert_post($new_post);
        
        if (is_wp_error($new_id)) {
            return array('success' => false, 'error' => $new_id->get_error_message());
        }
        
        // Copy Elementor data
        $elementor_data = get_post_meta($source_id, '_elementor_data', true);
        if (!empty($elementor_data)) {
            update_post_meta($new_id, '_elementor_data', $elementor_data);
        }
        
        // Copy featured image
        $thumbnail_id = get_post_thumbnail_id($source_id);
        if ($thumbnail_id) {
            set_post_thumbnail($new_id, $thumbnail_id);
        }
        
        // Log change
        $this->log_change('duplicate', 'elementor_page', $new_id, null, array('source' => $source_id));
        
        return array(
            'success' => true,
            'new_page_id' => $new_id,
            'url' => get_permalink($new_id),
            'message' => __('Page duplicated successfully', 'wp-agent-core')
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
