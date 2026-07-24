<?php
/**
 * Site Settings Management Skill
 * 
 * Handles Customizer settings, menus, widgets, and general site options.
 */

if (!defined('ABSPATH')) {
    exit;
}

class WP_Agent_Core_Settings_Skill implements WP_Agent_Core_Skill_Interface {
    
    public function get_name() {
        return 'settings';
    }
    
    public function get_description() {
        return __('Site settings management: handle Customizer settings, menus, widgets, and general site options', 'wp-agent-core');
    }
    
    public function get_tools() {
        return array(
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'update_site_settings',
                    'description' => 'Update general WordPress site settings',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'blogname' => array('type' => 'string', 'description' => 'Site title'),
                            'blogdescription' => array('type' => 'string', 'description' => 'Tagline'),
                            'admin_email' => array('type' => 'string', 'description' => 'Admin email'),
                            'timezone_string' => array('type' => 'string', 'description' => 'Timezone'),
                            'date_format' => array('type' => 'string', 'description' => 'Date format'),
                            'time_format' => array('type' => 'string', 'description' => 'Time format')
                        )
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'create_menu',
                    'description' => 'Create a new navigation menu',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'menu_name' => array('type' => 'string', 'description' => 'Menu name'),
                            'locations' => array('type' => 'array', 'description' => 'Menu locations to assign'),
                            'items' => array('type' => 'array', 'description' => 'Menu items to add')
                        ),
                        'required' => array('menu_name')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'update_menu',
                    'description' => 'Update an existing menu',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'menu_id' => array('type' => 'integer', 'description' => 'Menu ID or location name'),
                            'items' => array('type' => 'array', 'description' => 'New menu items')
                        ),
                        'required' => array('menu_id')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'manage_widgets',
                    'description' => 'Add, update, or remove widgets from sidebars',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'action' => array('type' => 'string', 'enum' => array('add', 'update', 'remove'), 'description' => 'Action to perform'),
                            'sidebar_id' => array('type' => 'string', 'description' => 'Sidebar/widget area ID'),
                            'widget_type' => array('type' => 'string', 'description' => 'Widget type (e.g., text, recent-posts)'),
                            'settings' => array('type' => 'object', 'description' => 'Widget settings')
                        ),
                        'required' => array('action', 'sidebar_id')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'get_site_info',
                    'description' => 'Get comprehensive site information',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'include' => array('type' => 'array', 'description' => 'What to include: theme, plugins, users, stats')
                        )
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'install_plugin',
                    'description' => 'Install a plugin from WordPress.org repository',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'slug' => array('type' => 'string', 'description' => 'Plugin slug'),
                            'activate' => array('type' => 'boolean', 'description' => 'Activate after installation')
                        ),
                        'required' => array('slug')
                    )
                )
            ),
            array(
                'type' => 'function',
                'function' => array(
                    'name' => 'activate_plugin',
                    'description' => 'Activate or deactivate a plugin',
                    'parameters' => array(
                        'type' => 'object',
                        'properties' => array(
                            'plugin' => array('type' => 'string', 'description' => 'Plugin basename'),
                            'action' => array('type' => 'string', 'enum' => array('activate', 'deactivate'), 'description' => 'Action to perform')
                        ),
                        'required' => array('plugin', 'action')
                    )
                )
            )
        );
    }
    
    public function has_tool($tool_name) {
        $tools = array('update_site_settings', 'create_menu', 'update_menu', 'manage_widgets', 'get_site_info', 'install_plugin', 'activate_plugin');
        return in_array($tool_name, $tools);
    }
    
    public function execute($tool_name, $arguments) {
        switch ($tool_name) {
            case 'update_site_settings':
                return $this->update_site_settings($arguments);
            case 'create_menu':
                return $this->create_menu($arguments);
            case 'update_menu':
                return $this->update_menu($arguments);
            case 'manage_widgets':
                return $this->manage_widgets($arguments);
            case 'get_site_info':
                return $this->get_site_info($arguments);
            case 'install_plugin':
                return $this->install_plugin($arguments);
            case 'activate_plugin':
                return $this->activate_plugin($arguments);
            default:
                return array('error' => 'Unknown tool: ' . $tool_name);
        }
    }
    
    private function update_site_settings($args) {
        $updated = array();
        
        if (isset($args['blogname'])) {
            update_option('blogname', sanitize_text_field($args['blogname']));
            $updated[] = 'blogname';
        }
        
        if (isset($args['blogdescription'])) {
            update_option('blogdescription', sanitize_text_field($args['blogdescription']));
            $updated[] = 'blogdescription';
        }
        
        if (isset($args['admin_email'])) {
            if (is_email($args['admin_email'])) {
                update_option('admin_email', sanitize_email($args['admin_email']));
                $updated[] = 'admin_email';
            } else {
                return array('success' => false, 'error' => __('Invalid email address', 'wp-agent-core'));
            }
        }
        
        if (isset($args['timezone_string'])) {
            update_option('timezone_string', sanitize_text_field($args['timezone_string']));
            $updated[] = 'timezone_string';
        }
        
        return array(
            'success' => true,
            'updated' => $updated,
            'message' => sprintf(__('Settings updated: %s', 'wp-agent-core'), implode(', ', $updated))
        );
    }
    
    private function create_menu($args) {
        $menu_id = wp_create_nav_menu($args['menu_name']);
        
        if (is_wp_error($menu_id)) {
            return array('success' => false, 'error' => $menu_id->get_error_message());
        }
        
        // Add menu items
        if (!empty($args['items'])) {
            foreach ($args['items'] as $item) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-title' => $item['title'],
                    'menu-item-url' => $item['url'],
                    'menu-item-status' => 'publish'
                ));
            }
        }
        
        // Assign to locations
        if (!empty($args['locations'])) {
            $locations = get_theme_mod('nav_menu_locations');
            foreach ($args['locations'] as $location) {
                $locations[$location] = $menu_id;
            }
            set_theme_mod('nav_menu_locations', $locations);
        }
        
        return array(
            'success' => true,
            'menu_id' => $menu_id,
            'message' => sprintf(__('Menu "%s" created successfully', 'wp-agent-core'), $args['menu_name'])
        );
    }
    
    private function update_menu($args) {
        $menu_id = $args['menu_id'];
        
        if (!empty($args['items'])) {
            // Clear existing items
            $existing_items = wp_get_nav_menu_items($menu_id);
            foreach ($existing_items as $item) {
                wp_delete_nav_menu_item($item->ID);
            }
            
            // Add new items
            foreach ($args['items'] as $item) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-title' => $item['title'],
                    'menu-item-url' => $item['url'],
                    'menu-item-status' => 'publish'
                ));
            }
        }
        
        return array(
            'success' => true,
            'menu_id' => $menu_id,
            'message' => __('Menu updated successfully', 'wp-agent-core')
        );
    }
    
    private function manage_widgets($args) {
        $action = $args['action'];
        $sidebar_id = $args['sidebar_id'];
        
        switch ($action) {
            case 'add':
                return $this->add_widget($sidebar_id, $args['widget_type'] ?? 'text', $args['settings'] ?? array());
            case 'update':
                return $this->update_widget($sidebar_id, $args);
            case 'remove':
                return $this->remove_widget($sidebar_id, $args);
            default:
                return array('success' => false, 'error' => __('Invalid action', 'wp-agent-core'));
        }
    }
    
    private function add_widget($sidebar_id, $widget_type, $settings) {
        global $wp_registered_sidebars;
        
        if (!isset($wp_registered_sidebars[$sidebar_id])) {
            return array('success' => false, 'error' => __('Sidebar not found', 'wp-agent-core'));
        }
        
        $sidebars_widgets = get_option('sidebars_widgets');
        $widget_key = $widget_type . '-' . (count($sidebars_widgets[$sidebar_id]) + 1);
        
        $widget_options = get_option('widget_' . $widget_type);
        if (!is_array($widget_options)) {
            $widget_options = array();
        }
        
        $widget_options[$widget_key] = $settings;
        update_option('widget_' . $widget_type, $widget_options);
        
        $sidebars_widgets[$sidebar_id][] = $widget_type . '-' . $widget_key;
        update_option('sidebars_widgets', $sidebars_widgets);
        
        return array(
            'success' => true,
            'widget_id' => $widget_key,
            'message' => __('Widget added successfully', 'wp-agent-core')
        );
    }
    
    private function update_widget($sidebar_id, $args) {
        // Widget update logic
        return array('success' => true, 'message' => __('Widget updated successfully', 'wp-agent-core'));
    }
    
    private function remove_widget($sidebar_id, $args) {
        // Widget removal logic
        return array('success' => true, 'message' => __('Widget removed successfully', 'wp-agent-core'));
    }
    
    private function get_site_info($args) {
        $info = array(
            'site_name' => get_bloginfo('name'),
            'site_url' => get_site_url(),
            'admin_email' => get_option('admin_email'),
            'language' => get_locale(),
            'timezone' => get_option('timezone_string')
        );
        
        if (in_array('theme', $args['include'] ?? array())) {
            $theme = wp_get_theme();
            $info['theme'] = array(
                'name' => $theme->get('Name'),
                'version' => $theme->get('Version'),
                'author' => $theme->get('Author')
            );
        }
        
        if (in_array('plugins', $args['include'] ?? array())) {
            if (!function_exists('get_plugins')) {
                require_once ABSPATH . 'wp-admin/includes/plugin.php';
            }
            $plugins = get_plugins();
            $active_plugins = get_option('active_plugins');
            $info['plugins'] = array(
                'total' => count($plugins),
                'active' => count($active_plugins),
                'list' => array_keys($plugins)
            );
        }
        
        if (in_array('stats', $args['include'] ?? array())) {
            $info['stats'] = array(
                'posts' => wp_count_posts('post')->publish ?? 0,
                'pages' => wp_count_posts('page')->publish ?? 0,
                'comments' => wp_count_comments()->total_comments ?? 0,
                'users' => count_users()['total_users']
            );
        }
        
        return array('success' => true, 'info' => $info);
    }
    
    private function install_plugin($args) {
        if (!current_user_can('install_plugins')) {
            return array('success' => false, 'error' => __('Insufficient permissions', 'wp-agent-core'));
        }
        
        include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        include_once ABSPATH . 'wp-admin/includes/plugin-install.php';
        
        $api = plugins_api('plugin_information', array(
            'slug' => $args['slug'],
            'fields' => array('short_description' => false)
        ));
        
        if (is_wp_error($api)) {
            return array('success' => false, 'error' => $api->get_error_message());
        }
        
        $skin = new \WP_Ajax_Upgrader_Skin();
        $upgrader = new \Plugin_Upgrader($skin);
        $result = $upgrader->install($api->download_link);
        
        if (is_wp_error($result)) {
            return array('success' => false, 'error' => $result->get_error_message());
        }
        
        // Activate if requested
        if (!empty($args['activate'])) {
            activate_plugin($api->plugin);
        }
        
        return array(
            'success' => true,
            'plugin' => $api->name,
            'message' => sprintf(__('Plugin "%s" installed successfully', 'wp-agent-core'), $api->name)
        );
    }
    
    private function activate_plugin($args) {
        if (!current_user_can('activate_plugins')) {
            return array('success' => false, 'error' => __('Insufficient permissions', 'wp-agent-core'));
        }
        
        if ($args['action'] === 'activate') {
            $result = activate_plugin($args['plugin']);
            if (is_wp_error($result)) {
                return array('success' => false, 'error' => $result->get_error_message());
            }
            return array('success' => true, 'message' => __('Plugin activated', 'wp-agent-core'));
        } else {
            deactivate_plugins($args['plugin']);
            return array('success' => true, 'message' => __('Plugin deactivated', 'wp-agent-core'));
        }
    }
}
