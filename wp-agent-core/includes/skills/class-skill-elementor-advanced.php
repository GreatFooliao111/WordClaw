<?php
/**
 * Advanced Elementor Skill - Professional Grade
 * 
 * Provides comprehensive Elementor page building capabilities including:
 * - Advanced container generation (Flexbox/Grid)
 * - Responsive design system
 * - Dynamic content integration
 * - Global styles management
 * - Performance optimization
 * - Structure analysis and refactoring
 * 
 * @package WP_Agent_Core
 * @since 1.1.0
 */

namespace WP_Agent_Core\Skills;

use WP_Agent_Core\Runtime\Tool_Result;
use Elementor\Plugin as ElementorPlugin;
use Elementor\Core\Files\CSS\Post as Post_CSS_File;
use Elementor\Core\Files\CSS_Global as Global_CSS_File;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Advanced Elementor Skill Class
 */
class Skill_Elementor_Advanced implements Skill_Interface {

    /**
     * Minimum required Elementor version
     */
    const MIN_ELEMENTOR_VERSION = '3.6.0';
    
    /**
     * Minimum Elementor Pro version for Pro features
     */
    const MIN_ELEMENTOR_PRO_VERSION = '3.6.0';

    /**
     * Cache for Elementor data
     */
    private static $elementor_data_cache = [];

    /**
     * Get skill identifier
     */
    public function get_id(): string {
        return 'elementor_advanced';
    }

    /**
     * Get skill name (translatable)
     */
    public function get_name(): string {
        return __('Elementor Advanced Builder', 'wp-agent-core');
    }

    /**
     * Get skill description (translatable)
     */
    public function get_description(): string {
        return __('Advanced Elementor page building with containers, responsive design, dynamic content, and performance optimization', 'wp-agent-core');
    }

    /**
     * Check if skill is available
     */
    public function is_available(): bool {
        // Check if Elementor is installed and activated
        if (!did_action('elementor/loaded')) {
            return false;
        }

        // Check minimum version
        if (!version_compare(ELEMENTOR_VERSION, self::MIN_ELEMENTOR_VERSION, '>=')) {
            error_log('[WP Agent Core] Elementor version too old: ' . ELEMENTOR_VERSION);
            return false;
        }

        return true;
    }

    /**
     * Check if Elementor Pro is active
     */
    private function is_pro_active(): bool {
        return defined('ELEMENTOR_PRO_VERSION') && 
               version_compare(ELEMENTOR_PRO_VERSION, self::MIN_ELEMENTOR_PRO_VERSION, '>=');
    }

    /**
     * Get available tools
     */
    public function get_tools(): array {
        $tools = [
            [
                'name' => 'create_advanced_container',
                'description' => __('Create advanced Flexbox or Grid container with nested elements, responsive settings, and custom styling', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'page_id' => ['type' => 'integer', 'description' => 'Target page ID'],
                        'container_type' => ['type' => 'string', 'enum' => ['flex', 'grid'], 'description' => 'Container type'],
                        'parent_id' => ['type' => 'string', 'description' => 'Parent container ID (for nesting)'],
                        'structure' => [
                            'type' => 'object',
                            'description' => 'Container structure configuration',
                            'properties' => [
                                'direction' => ['type' => 'string', 'enum' => ['row', 'column', 'row-reverse', 'column-reverse']],
                                'wrap' => ['type' => 'string', 'enum' => ['nowrap', 'wrap', 'wrap-reverse']],
                                'justify_content' => ['type' => 'string', 'enum' => ['flex-start', 'flex-end', 'center', 'space-between', 'space-around', 'space-evenly']],
                                'align_items' => ['type' => 'string', 'enum' => ['stretch', 'flex-start', 'flex-end', 'center', 'baseline']],
                                'gap' => ['type' => 'string', 'description' => 'Gap between items (e.g., "20px")'],
                                'columns' => ['type' => 'integer', 'description' => 'Number of columns (for grid)'],
                                'rows' => ['type' => 'integer', 'description' => 'Number of rows (for grid)']
                            ]
                        ],
                        'content' => ['type' => 'array', 'description' => 'Child elements to add'],
                        'responsive' => [
                            'type' => 'object',
                            'description' => 'Responsive overrides for tablet/mobile'
                        ],
                        'global_colors' => ['type' => 'boolean', 'description' => 'Use global colors from Elementor'],
                        'global_typography' => ['type' => 'boolean', 'description' => 'Use global typography from Elementor']
                    ],
                    'required' => ['page_id', 'container_type']
                ]
            ],
            [
                'name' => 'add_widget_to_container',
                'description' => __('Add widget to specific container with advanced styling options', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'page_id' => ['type' => 'integer'],
                        'container_id' => ['type' => 'string'],
                        'widget_type' => ['type' => 'string', 'description' => 'Widget type (heading, button, image, icon-box, text-editor, video, spacer, divider, google_maps, form, posts, portfolio)'],
                        'settings' => ['type' => 'object', 'description' => 'Widget settings'],
                        'position' => ['type' => 'integer', 'description' => 'Position in container (0-based index)'],
                        'animations' => [
                            'type' => 'object',
                            'properties' => [
                                'entrance_animation' => ['type' => 'string'],
                                'entrance_animation_duration' => ['type' => 'string'],
                                'hover_animation' => ['type' => 'string']
                            ]
                        ],
                        'custom_css' => ['type' => 'string', 'description' => 'Custom CSS (Pro only)']
                    ],
                    'required' => ['page_id', 'container_id', 'widget_type']
                ]
            ],
            [
                'name' => 'apply_responsive_design',
                'description' => __('Apply responsive design rules across breakpoints (desktop, tablet, mobile)', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'page_id' => ['type' => 'integer'],
                        'element_id' => ['type' => 'string'],
                        'breakpoint' => ['type' => 'string', 'enum' => ['tablet', 'mobile']],
                        'changes' => [
                            'type' => 'object',
                            'description' => 'Style changes for this breakpoint',
                            'additionalProperties' => true
                        ]
                    ],
                    'required' => ['page_id', 'element_id', 'breakpoint', 'changes']
                ]
            ],
            [
                'name' => 'analyze_page_structure',
                'description' => __('Analyze page structure and provide detailed insights about containers, widgets, and performance', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'page_id' => ['type' => 'integer'],
                        'include_performance' => ['type' => 'boolean', 'description' => 'Include performance metrics'],
                        'include_accessibility' => ['type' => 'boolean', 'description' => 'Include accessibility checks']
                    ],
                    'required' => ['page_id']
                ]
            ],
            [
                'name' => 'duplicate_element',
                'description' => __('Duplicate container or widget with all settings and content', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'page_id' => ['type' => 'integer'],
                        'element_id' => ['type' => 'string'],
                        'position' => ['type' => 'integer', 'description' => 'Position to insert duplicate']
                    ],
                    'required' => ['page_id', 'element_id']
                ]
            ],
            [
                'name' => 'move_element',
                'description' => __('Move element to different container or position', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'page_id' => ['type' => 'integer'],
                        'element_id' => ['type' => 'string'],
                        'target_container_id' => ['type' => 'string'],
                        'position' => ['type' => 'integer']
                    ],
                    'required' => ['page_id', 'element_id', 'target_container_id', 'position']
                ]
            ],
            [
                'name' => 'apply_global_styles',
                'description' => __('Apply global colors and typography from Elementor site settings', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'page_id' => ['type' => 'integer'],
                        'element_ids' => ['type' => 'array', 'items' => ['type' => 'string']],
                        'color_id' => ['type' => 'string', 'description' => 'Global color ID to apply'],
                        'typography_id' => ['type' => 'string', 'description' => 'Global typography ID to apply']
                    ],
                    'required' => ['page_id']
                ]
            ],
            [
                'name' => 'optimize_performance',
                'description' => __('Optimize page performance by reducing DOM elements, lazy loading, and CSS improvements', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'page_id' => ['type' => 'integer'],
                        'optimizations' => [
                            'type' => 'array',
                            'items' => [
                                'type' => 'string',
                                'enum' => ['reduce_dom', 'lazy_load_images', 'minify_css', 'remove_unused_widgets', 'optimize_fonts']
                            ]
                        ]
                    ],
                    'required' => ['page_id']
                ]
            ],
            [
                'name' => 'create_section_template',
                'description' => __('Create reusable section template with predefined structure', 'wp-agent-core'),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'template_type' => ['type' => 'string', 'enum' => ['hero', 'features', 'testimonials', 'pricing', 'cta', 'footer', 'header']],
                        'style_preset' => ['type' => 'string', 'enum' => ['modern', 'minimal', 'bold', 'elegant', 'playful']],
                        'color_scheme' => ['type' => 'string', 'description' => 'Color scheme name or custom colors'],
                        'save_as_template' => ['type' => 'boolean', 'description' => 'Save as Elementor template']
                    ],
                    'required' => ['template_type']
                ]
            ]
        ];

        // Add Pro-only tools
        if ($this->is_pro_active()) {
            $tools = array_merge($tools, [
                [
                    'name' => 'create_theme_builder_template',
                    'description' => __('Create Theme Builder template (Header, Footer, Single, Archive, 404)', 'wp-agent-core'),
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'template_type' => ['type' => 'string', 'enum' => ['header', 'footer', 'single-post', 'single-page', 'archive', '404', 'product', 'product-archive']],
                            'display_conditions' => ['type' => 'array', 'description' => 'Display conditions'],
                            'structure' => ['type' => 'object', 'description' => 'Template structure']
                        ],
                        'required' => ['template_type']
                    ]
                ],
                [
                    'name' => 'create_dynamic_form',
                    'description' => __('Create advanced form with conditional logic and integrations', 'wp-agent-core'),
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'form_name' => ['type' => 'string'],
                            'fields' => ['type' => 'array', 'description' => 'Form fields configuration'],
                            'actions_after_submit' => ['type' => 'array', 'description' => 'Actions after submit'],
                            'conditional_logic' => ['type' => 'array', 'description' => 'Conditional logic rules']
                        ],
                        'required' => ['form_name', 'fields']
                    ]
                ],
                [
                    'name' => 'create_loop_grid',
                    'description' => __('Create Loop Grid for posts/products with custom layout', 'wp-agent-core'),
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'query_type' => ['type' => 'string', 'enum' => ['posts', 'products', 'custom']],
                            'layout' => ['type' => 'string', 'enum' => ['grid', 'masonry', 'carousel', 'list']],
                            'columns' => ['type' => 'integer'],
                            'posts_per_page' => ['type' => 'integer'],
                            'template_structure' => ['type' => 'object', 'description' => 'Item template structure']
                        ],
                        'required' => ['query_type', 'layout']
                    ]
                ],
                [
                    'name' => 'apply_dynamic_tags',
                    'description' => __('Apply dynamic tags to elements for dynamic content', 'wp-agent-core'),
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'page_id' => ['type' => 'integer'],
                            'element_id' => ['type' => 'string'],
                            'field' => ['type' => 'string', 'description' => 'Field to make dynamic'],
                            'dynamic_tag' => ['type' => 'string', 'description' => 'Dynamic tag type'],
                            'settings' => ['type' => 'object', 'description' => 'Dynamic tag settings']
                        ],
                        'required' => ['page_id', 'element_id', 'field', 'dynamic_tag']
                    ]
                ],
                [
                    'name' => 'add_custom_css',
                    'description' => __('Add custom CSS to element (Elementor Pro feature)', 'wp-agent-core'),
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'page_id' => ['type' => 'integer'],
                            'element_id' => ['type' => 'string'],
                            'css_code' => ['type' => 'string', 'description' => 'CSS code without selectors'],
                            'scope' => ['type' => 'string', 'enum' => ['element', 'page', 'global']]
                        ],
                        'required' => ['page_id', 'element_id', 'css_code']
                    ]
                ]
            ]);
        }

        return $tools;
    }

    /**
     * Execute tool
     */
    public function execute_tool(string $tool_name, array $input): Tool_Result {
        try {
            // Verify Elementor is loaded
            if (!$this->is_available()) {
                return new Tool_Result(
                    false,
                    __('Elementor is not active or version is incompatible', 'wp-agent-core'),
                    ['error_code' => 'elementor_not_available']
                );
            }

            switch ($tool_name) {
                case 'create_advanced_container':
                    return $this->create_advanced_container($input);
                
                case 'add_widget_to_container':
                    return $this->add_widget_to_container($input);
                
                case 'apply_responsive_design':
                    return $this->apply_responsive_design($input);
                
                case 'analyze_page_structure':
                    return $this->analyze_page_structure($input);
                
                case 'duplicate_element':
                    return $this->duplicate_element($input);
                
                case 'move_element':
                    return $this->move_element($input);
                
                case 'apply_global_styles':
                    return $this->apply_global_styles($input);
                
                case 'optimize_performance':
                    return $this->optimize_performance($input);
                
                case 'create_section_template':
                    return $this->create_section_template($input);
                
                // Pro tools
                case 'create_theme_builder_template':
                    return $this->check_pro_and_execute('create_theme_builder_template', $input);
                
                case 'create_dynamic_form':
                    return $this->check_pro_and_execute('create_dynamic_form', $input);
                
                case 'create_loop_grid':
                    return $this->check_pro_and_execute('create_loop_grid', $input);
                
                case 'apply_dynamic_tags':
                    return $this->check_pro_and_execute('apply_dynamic_tags', $input);
                
                case 'add_custom_css':
                    return $this->check_pro_and_execute('add_custom_css', $input);
                
                default:
                    return new Tool_Result(
                        false,
                        sprintf(__('Unknown tool: %s', 'wp-agent-core'), $tool_name),
                        ['error_code' => 'unknown_tool']
                    );
            }
        } catch (\Exception $e) {
            error_log('[WP Agent Core] Elementor Advanced Error: ' . $e->getMessage());
            return new Tool_Result(
                false,
                __('An error occurred while processing Elementor operation', 'wp-agent-core'),
                ['error_code' => 'internal_error', 'details' => sanitize_text_field($e->getMessage())]
            );
        }
    }

    /**
     * Check Pro availability and execute
     */
    private function check_pro_and_execute(string $tool_name, array $input): Tool_Result {
        if (!$this->is_pro_active()) {
            return new Tool_Result(
                false,
                __('This feature requires Elementor Pro', 'wp-agent-core'),
                ['error_code' => 'pro_required']
            );
        }

        $method = 'execute_' . $tool_name;
        if (method_exists($this, $method)) {
            return $this->$method($input);
        }

        return new Tool_Result(
            false,
            sprintf(__('Tool method not found: %s', 'wp-agent-core'), $tool_name),
            ['error_code' => 'method_not_found']
        );
    }

    /**
     * Create advanced container
     */
    private function create_advanced_container(array $input): Tool_Result {
        $page_id = absint($input['page_id'] ?? 0);
        $container_type = sanitize_text_field($input['container_type'] ?? 'flex');
        $parent_id = isset($input['parent_id']) ? sanitize_text_field($input['parent_id']) : null;
        
        if (!$page_id) {
            return new Tool_Result(false, __('Invalid page ID', 'wp-agent-core'));
        }

        // Get current Elementor data
        $data = $this->get_elementor_data($page_id);
        if (is_wp_error($data)) {
            return new Tool_Result(false, $data->get_error_message());
        }

        // Generate unique container ID
        $container_id = 'container-' . wp_generate_uuid4();
        
        // Build container structure
        $container = [
            'id' => $container_id,
            'elType' => 'container',
            'settings' => [
                'content_width' => $container_type === 'grid' ? 'full' : 'boxed',
            ],
            'elements' => [],
            'isInner' => !empty($parent_id)
        ];

        // Apply flexbox/grid settings
        if (!empty($input['structure'])) {
            $structure = $input['structure'];
            
            if (isset($structure['direction'])) {
                $container['settings']['flex_direction'] = sanitize_text_field($structure['direction']);
            }
            
            if (isset($structure['wrap'])) {
                $container['settings']['flex_wrap'] = sanitize_text_field($structure['wrap']);
            }
            
            if (isset($structure['justify_content'])) {
                $container['settings']['justify_content'] = sanitize_text_field($structure['justify_content']);
            }
            
            if (isset($structure['align_items'])) {
                $container['settings']['align_items'] = sanitize_text_field($structure['align_items']);
            }
            
            if (isset($structure['gap'])) {
                $container['settings']['gap'] = sanitize_text_field($structure['gap']);
            }

            // Grid-specific settings
            if ($container_type === 'grid') {
                if (isset($structure['columns'])) {
                    $container['settings']['grid_columns'] = absint($structure['columns']);
                }
                if (isset($structure['rows'])) {
                    $container['settings']['grid_rows'] = absint($structure['rows']);
                }
            }
        }

        // Apply global styles if requested
        if (!empty($input['global_colors'])) {
            $container['settings']['background_background'] = 'classic';
            $container['settings']['background_color'] = '{{VALUES.global-colors.accent}}';
        }

        if (!empty($input['global_typography'])) {
            $container['settings']['typography_typography'] = 'custom';
            $container['settings']['typography_font_family'] = '{{VALUES.global-fonts.text}}';
        }

        // Add child elements
        if (!empty($input['content']) && is_array($input['content'])) {
            foreach ($input['content'] as $index => $child) {
                $child_element = $this->build_child_element($child, $index);
                if ($child_element) {
                    $container['elements'][] = $child_element;
                }
            }
        }

        // Insert container into page data
        if ($parent_id) {
            // Find parent and add as child
            $parent_found = $this->find_element_by_id($data, $parent_id);
            if ($parent_found) {
                if (!isset($parent_found['elements'])) {
                    $parent_found['elements'] = [];
                }
                $parent_found['elements'][] = $container;
            } else {
                return new Tool_Result(false, __('Parent container not found', 'wp-agent-core'));
            }
        } else {
            // Add as top-level container
            array_unshift($data, $container);
        }

        // Save Elementor data
        $saved = $this->save_elementor_data($page_id, $data);
        if (is_wp_error($saved)) {
            return new Tool_Result(false, $saved->get_error_message());
        }

        // Regenerate CSS
        $this->regenerate_css($page_id);

        return new Tool_Result(
            true,
            sprintf(__('Container created successfully with ID: %s', 'wp-agent-core'), $container_id),
            [
                'container_id' => $container_id,
                'container_type' => $container_type,
                'page_id' => $page_id,
                'elements_count' => count($container['elements'])
            ]
        );
    }

    /**
     * Build child element (container or widget)
     */
    private function build_child_element(array $config, int $index): ?array {
        $type = sanitize_text_field($config['type'] ?? 'container');
        
        if ($type === 'container') {
            // Recursive container creation
            $nested_config = [
                'page_id' => 0, // Not needed for nested
                'container_type' => sanitize_text_field($config['container_type'] ?? 'flex'),
                'structure' => $config['structure'] ?? [],
                'content' => $config['content'] ?? []
            ];
            
            $result = $this->create_advanced_container($nested_config);
            return $result->is_success() ? $result->get_data()['element_data'] : null;
        } else {
            // Widget creation
            return $this->create_widget_element($config, $index);
        }
    }

    /**
     * Create widget element
     */
    private function create_widget_element(array $config, int $index): array {
        $widget_type = sanitize_text_field($config['widget_type'] ?? 'heading');
        $widget_id = $widget_type . '-' . wp_generate_uuid4();
        
        $element = [
            'id' => $widget_id,
            'elType' => 'widget',
            'widgetType' => $widget_type,
            'settings' => [],
            'elements' => []
        ];

        // Common widget settings based on type
        switch ($widget_type) {
            case 'heading':
                $element['settings'] = [
                    'title' => sanitize_text_field($config['text'] ?? __('Sample Heading', 'wp-agent-core')),
                    'size' => sanitize_text_field($config['size'] ?? 'large'),
                    'align' => sanitize_text_field($config['align'] ?? 'center')
                ];
                break;
            
            case 'button':
                $element['settings'] = [
                    'text' => sanitize_text_field($config['text'] ?? __('Click Here', 'wp-agent-core')),
                    'link' => [
                        'url' => esc_url_raw($config['url'] ?? '#'),
                        'is_external' => !empty($config['external']),
                        'nofollow' => !empty($config['nofollow'])
                    ],
                    'align' => sanitize_text_field($config['align'] ?? 'center'),
                    'size' => sanitize_text_field($config['size'] ?? 'medium')
                ];
                break;
            
            case 'image':
                $attachment_id = absint($config['attachment_id'] ?? 0);
                $element['settings'] = [
                    'image' => [
                        'id' => $attachment_id,
                        'url' => $attachment_id ? wp_get_attachment_url($attachment_id) : ($config['url'] ?? ''),
                        'size' => sanitize_text_field($config['size'] ?? 'full'),
                        'dimension' => sanitize_text_field($config['dimension'] ?? 'full'),
                        'alt' => sanitize_text_field($config['alt'] ?? '')
                    ],
                    'align' => sanitize_text_field($config['align'] ?? 'center')
                ];
                break;
            
            case 'icon-box':
                $element['settings'] = [
                    'selected_icon' => [
                        'value' => sanitize_text_field($config['icon'] ?? 'fas fa-star'),
                        'library' => 'fa-solid'
                    ],
                    'title_text' => sanitize_text_field($config['title'] ?? __('Feature Title', 'wp-agent-core')),
                    'description_text' => sanitize_textarea_field($config['description'] ?? ''),
                    'view' => sanitize_text_field($config['view'] ?? 'default'),
                    'space' => sanitize_text_field($config['space'] ?? 'yes')
                ];
                break;
            
            case 'text-editor':
                $element['settings'] = [
                    'editor' => wp_kses_post($config['content'] ?? __('Sample text content goes here.', 'wp-agent-core'))
                ];
                break;
            
            case 'spacer':
                $element['settings'] = [
                    'space' => [
                        'size' => absint($config['height'] ?? 50),
                        'unit' => sanitize_text_field($config['unit'] ?? 'px')
                    ]
                ];
                break;
            
            case 'divider':
                $element['settings'] = [
                    'weight' => sanitize_text_field($config['weight'] ?? 'thin'),
                    'style' => sanitize_text_field($config['style'] ?? 'solid'),
                    'color' => sanitize_hex_color($config['color'] ?? '#000000')
                ];
                break;
            
            case 'google_maps':
                $element['settings'] = [
                    'address' => sanitize_text_field($config['address'] ?? 'New York, USA'),
                    'zoom' => absint($config['zoom'] ?? 15),
                    'height' => [
                        'size' => absint($config['height'] ?? 400),
                        'unit' => 'px'
                    ]
                ];
                break;
        }

        // Apply animations
        if (!empty($config['animations'])) {
            $anims = $config['animations'];
            if (isset($anims['entrance_animation'])) {
                $element['settings']['entrance_animation'] = sanitize_text_field($anims['entrance_animation']);
            }
            if (isset($anims['entrance_animation_duration'])) {
                $element['settings']['entrance_animation_duration'] = sanitize_text_field($anims['entrance_animation_duration']);
            }
            if (isset($anims['hover_animation'])) {
                $element['settings']['hover_animation'] = sanitize_text_field($anims['hover_animation']);
            }
        }

        // Apply custom CSS (Pro only)
        if (!empty($config['custom_css']) && $this->is_pro_active()) {
            $element['customCSS'] = wp_strip_all_tags($config['custom_css']);
        }

        return $element;
    }

    /**
     * Add widget to container
     */
    private function add_widget_to_container(array $input): Tool_Result {
        $page_id = absint($input['page_id'] ?? 0);
        $container_id = sanitize_text_field($input['container_id'] ?? '');
        $widget_type = sanitize_text_field($input['widget_type'] ?? 'heading');
        $position = isset($input['position']) ? absint($input['position']) : null;
        
        if (!$page_id || !$container_id) {
            return new Tool_Result(false, __('Invalid page ID or container ID', 'wp-agent-core'));
        }

        $data = $this->get_elementor_data($page_id);
        if (is_wp_error($data)) {
            return new Tool_Result(false, $data->get_error_message());
        }

        // Find target container
        $container = $this->find_element_by_id($data, $container_id);
        if (!$container) {
            return new Tool_Result(false, __('Container not found', 'wp-agent-core'));
        }

        // Create widget
        $widget = $this->create_widget_element($input['settings'] ?? [], $position ?? 0);
        
        if (!isset($container['elements'])) {
            $container['elements'] = [];
        }

        // Insert at specific position
        if ($position !== null && $position >= 0) {
            array_splice($container['elements'], $position, 0, [$widget]);
        } else {
            $container['elements'][] = $widget;
        }

        // Save changes
        $saved = $this->save_elementor_data($page_id, $data);
        if (is_wp_error($saved)) {
            return new Tool_Result(false, $saved->get_error_message());
        }

        $this->regenerate_css($page_id);

        return new Tool_Result(
            true,
            sprintf(__('Widget %s added successfully to container %s', 'wp-agent-core'), $widget_type, $container_id),
            [
                'widget_id' => $widget['id'],
                'widget_type' => $widget_type,
                'container_id' => $container_id
            ]
        );
    }

    /**
     * Apply responsive design
     */
    private function apply_responsive_design(array $input): Tool_Result {
        $page_id = absint($input['page_id'] ?? 0);
        $element_id = sanitize_text_field($input['element_id'] ?? '');
        $breakpoint = sanitize_text_field($input['breakpoint'] ?? 'tablet');
        $changes = $input['changes'] ?? [];

        if (!$page_id || !$element_id || empty($changes)) {
            return new Tool_Result(false, __('Invalid input parameters', 'wp-agent-core'));
        }

        $data = $this->get_elementor_data($page_id);
        if (is_wp_error($data)) {
            return new Tool_Result(false, $data->get_error_message());
        }

        $element = $this->find_element_by_id($data, $element_id);
        if (!$element) {
            return new Tool_Result(false, __('Element not found', 'wp-agent-core'));
        }

        // Apply responsive changes
        foreach ($changes as $key => $value) {
            $setting_key = sanitize_key($key) . '_' . $breakpoint;
            $element['settings'][$setting_key] = is_string($value) ? sanitize_text_field($value) : $value;
        }

        $saved = $this->save_elementor_data($page_id, $data);
        if (is_wp_error($saved)) {
            return new Tool_Result(false, $saved->get_error_message());
        }

        $this->regenerate_css($page_id);

        return new Tool_Result(
            true,
            sprintf(__('Responsive design applied for %s breakpoint', 'wp-agent-core'), $breakpoint),
            [
                'element_id' => $element_id,
                'breakpoint' => $breakpoint,
                'changes_count' => count($changes)
            ]
        );
    }

    /**
     * Analyze page structure
     */
    private function analyze_page_structure(array $input): Tool_Result {
        $page_id = absint($input['page_id'] ?? 0);
        $include_performance = !empty($input['include_performance']);
        $include_accessibility = !empty($input['include_accessibility']);

        if (!$page_id) {
            return new Tool_Result(false, __('Invalid page ID', 'wp-agent-core'));
        }

        $data = $this->get_elementor_data($page_id);
        if (is_wp_error($data)) {
            return new Tool_Result(false, $data->get_error_message());
        }

        $analysis = [
            'page_id' => $page_id,
            'total_elements' => 0,
            'containers' => [],
            'widgets' => [],
            'structure_tree' => [],
            'depth_levels' => 0
        ];

        // Recursive analysis
        $this->analyze_elements_recursive($data, $analysis, 0);

        // Performance metrics
        if ($include_performance) {
            $analysis['performance'] = [
                'dom_elements' => $analysis['total_elements'],
                'recommendation' => $analysis['total_elements'] > 100 
                    ? __('Consider reducing nested containers for better performance', 'wp-agent-core')
                    : __('DOM structure is optimized', 'wp-agent-core'),
                'estimated_load_impact' => $analysis['total_elements'] > 150 ? 'high' : ($analysis['total_elements'] > 80 ? 'medium' : 'low')
            ];
        }

        // Accessibility checks
        if ($include_accessibility) {
            $analysis['accessibility'] = $this->check_accessibility($data);
        }

        return new Tool_Result(
            true,
            __('Page structure analyzed successfully', 'wp-agent-core'),
            $analysis
        );
    }

    /**
     * Recursive element analysis
     */
    private function analyze_elements_recursive(array $elements, array &$analysis, int $depth) {
        foreach ($elements as $element) {
            $analysis['total_elements']++;
            
            if ($depth > $analysis['depth_levels']) {
                $analysis['depth_levels'] = $depth;
            }

            $node = [
                'id' => $element['id'] ?? 'unknown',
                'type' => $element['elType'] ?? 'unknown',
                'depth' => $depth
            ];

            if ($element['elType'] === 'container') {
                $node['widgetType'] = 'container';
                $analysis['containers'][] = $element['id'];
                
                if (!empty($element['elements'])) {
                    $node['children_count'] = count($element['elements']);
                    $node['children'] = [];
                    $this->analyze_elements_recursive($element['elements'], $analysis, $depth + 1);
                }
            } elseif ($element['elType'] === 'widget') {
                $node['widgetType'] = $element['widgetType'] ?? 'unknown';
                $analysis['widgets'][$element['widgetType'] ?? 'unknown'] = 
                    ($analysis['widgets'][$element['widgetType'] ?? 'unknown'] ?? 0) + 1;
            }

            $analysis['structure_tree'][] = $node;
        }
    }

    /**
     * Check accessibility
     */
    private function check_accessibility(array $data): array {
        $issues = [];
        $warnings = [];

        // Check for heading hierarchy
        $headings = [];
        $this->collect_headings($data, $headings);
        
        if (!empty($headings)) {
            $first_heading = reset($headings);
            if ($first_heading['level'] !== 'h1') {
                $issues[] = [
                    'type' => 'critical',
                    'message' => __('First heading should be H1 for proper SEO and accessibility', 'wp-agent-core'),
                    'element_id' => $first_heading['id']
                ];
            }
        }

        // Check for images without alt text
        $images_without_alt = 0;
        $this->count_images_without_alt($data, $images_without_alt);
        
        if ($images_without_alt > 0) {
            $warnings[] = [
                'type' => 'warning',
                'message' => sprintf(__('%d images missing alt text', 'wp-agent-core'), $images_without_alt)
            ];
        }

        return [
            'issues' => $issues,
            'warnings' => $warnings,
            'score' => max(0, 100 - (count($issues) * 20) - (count($warnings) * 5))
        ];
    }

    /**
     * Collect headings recursively
     */
    private function collect_headings(array $elements, array &$headings, int $level = 1) {
        foreach ($elements as $element) {
            if ($element['elType'] === 'widget' && $element['widgetType'] === 'heading') {
                $size = $element['settings']['size'] ?? 'h2';
                $headings[] = [
                    'id' => $element['id'],
                    'level' => $size,
                    'text' => $element['settings']['title'] ?? ''
                ];
            }

            if (!empty($element['elements'])) {
                $this->collect_headings($element['elements'], $headings, $level + 1);
            }
        }
    }

    /**
     * Count images without alt
     */
    private function count_images_without_alt(array $elements, int &$count) {
        foreach ($elements as $element) {
            if ($element['elType'] === 'widget' && $element['widgetType'] === 'image') {
                if (empty($element['settings']['alt'])) {
                    $count++;
                }
            }

            if (!empty($element['elements'])) {
                $this->count_images_without_alt($element['elements'], $count);
            }
        }
    }

    /**
     * Duplicate element
     */
    private function duplicate_element(array $input): Tool_Result {
        $page_id = absint($input['page_id'] ?? 0);
        $element_id = sanitize_text_field($input['element_id'] ?? '');
        $position = isset($input['position']) ? absint($input['position']) : null;

        if (!$page_id || !$element_id) {
            return new Tool_Result(false, __('Invalid input parameters', 'wp-agent-core'));
        }

        $data = $this->get_elementor_data($page_id);
        if (is_wp_error($data)) {
            return new Tool_Result(false, $data->get_error_message());
        }

        $element = $this->find_element_by_id($data, $element_id);
        if (!$element) {
            return new Tool_Result(false, __('Element not found', 'wp-agent-core'));
        }

        // Deep copy element
        $duplicate = $this->deep_copy_element($element);
        $duplicate['id'] = $element['elType'] . '-' . wp_generate_uuid4();

        // Find parent and insert
        $parent = $this->find_parent_of_element($data, $element_id);
        if ($parent) {
            if (!isset($parent['elements'])) {
                $parent['elements'] = [];
            }
            
            $index = $this->find_element_index_in_parent($parent, $element_id);
            $insert_position = $position !== null ? $position : ($index + 1);
            
            array_splice($parent['elements'], $insert_position, 0, [$duplicate]);
        }

        $saved = $this->save_elementor_data($page_id, $data);
        if (is_wp_error($saved)) {
            return new Tool_Result(false, $saved->get_error_message());
        }

        $this->regenerate_css($page_id);

        return new Tool_Result(
            true,
            __('Element duplicated successfully', 'wp-agent-core'),
            [
                'original_id' => $element_id,
                'duplicate_id' => $duplicate['id']
            ]
        );
    }

    /**
     * Deep copy element with all children
     */
    private function deep_copy_element(array $element): array {
        $copy = $element;
        
        if (!empty($element['elements'])) {
            $copy['elements'] = [];
            foreach ($element['elements'] as $child) {
                $child_copy = $this->deep_copy_element($child);
                $child_copy['id'] = $child['elType'] . '-' . wp_generate_uuid4();
                $copy['elements'][] = $child_copy;
            }
        }

        return $copy;
    }

    /**
     * Find parent of element
     */
    private function find_parent_of_element(array $elements, string $target_id, ?array $parent = null): ?array {
        foreach ($elements as $element) {
            if (($element['id'] ?? '') === $target_id) {
                return $parent;
            }

            if (!empty($element['elements'])) {
                $found = $this->find_parent_of_element($element['elements'], $target_id, $element);
                if ($found) {
                    return $found;
                }
            }
        }

        return null;
    }

    /**
     * Find element index in parent
     */
    private function find_element_index_in_parent(array $parent, string $element_id): int {
        if (!isset($parent['elements'])) {
            return 0;
        }

        foreach ($parent['elements'] as $index => $element) {
            if (($element['id'] ?? '') === $element_id) {
                return $index;
            }
        }

        return 0;
    }

    /**
     * Move element
     */
    private function move_element(array $input): Tool_Result {
        // Implementation for moving elements between containers
        $page_id = absint($input['page_id'] ?? 0);
        $element_id = sanitize_text_field($input['element_id'] ?? '');
        $target_container_id = sanitize_text_field($input['target_container_id'] ?? '');
        $position = absint($input['position'] ?? 0);

        if (!$page_id || !$element_id || !$target_container_id) {
            return new Tool_Result(false, __('Invalid input parameters', 'wp-agent-core'));
        }

        $data = $this->get_elementor_data($page_id);
        if (is_wp_error($data)) {
            return new Tool_Result(false, $data->get_error_message());
        }

        // Find and remove element from current location
        $element = $this->extract_element($data, $element_id);
        if (!$element) {
            return new Tool_Result(false, __('Element not found', 'wp-agent-core'));
        }

        // Find target container and insert
        $target = $this->find_element_by_id($data, $target_container_id);
        if (!$target || $target['elType'] !== 'container') {
            return new Tool_Result(false, __('Target container not found', 'wp-agent-core'));
        }

        if (!isset($target['elements'])) {
            $target['elements'] = [];
        }

        array_splice($target['elements'], $position, 0, [$element]);

        $saved = $this->save_elementor_data($page_id, $data);
        if (is_wp_error($saved)) {
            return new Tool_Result(false, $saved->get_error_message());
        }

        $this->regenerate_css($page_id);

        return new Tool_Result(
            true,
            __('Element moved successfully', 'wp-agent-core'),
            [
                'element_id' => $element_id,
                'new_container_id' => $target_container_id,
                'position' => $position
            ]
        );
    }

    /**
     * Extract element from tree
     */
    private function extract_element(array &$elements, string $target_id): ?array {
        foreach ($elements as $index => $element) {
            if (($element['id'] ?? '') === $target_id) {
                $extracted = $element;
                array_splice($elements, $index, 1);
                return $extracted;
            }

            if (!empty($element['elements'])) {
                $found = $this->extract_element($element['elements'], $target_id);
                if ($found) {
                    return $found;
                }
            }
        }

        return null;
    }

    /**
     * Apply global styles
     */
    private function apply_global_styles(array $input): Tool_Result {
        $page_id = absint($input['page_id'] ?? 0);
        $element_ids = $input['element_ids'] ?? [];
        $color_id = isset($input['color_id']) ? sanitize_text_field($input['color_id']) : null;
        $typography_id = isset($input['typography_id']) ? sanitize_text_field($input['typography_id']) : null;

        if (!$page_id) {
            return new Tool_Result(false, __('Invalid page ID', 'wp-agent-core'));
        }

        $data = $this->get_elementor_data($page_id);
        if (is_wp_error($data)) {
            return new Tool_Result(false, $data->get_error_message());
        }

        $applied_count = 0;

        foreach ($element_ids as $element_id) {
            $element = $this->find_element_by_id($data, sanitize_text_field($element_id));
            if ($element) {
                if ($color_id) {
                    $element['settings']['background_color'] = '{{VALUES.global-colors.' . sanitize_key($color_id) . '}}';
                }
                
                if ($typography_id) {
                    $element['settings']['typography_typography'] = 'custom';
                    $element['settings']['typography_font_family'] = '{{VALUES.global-fonts.' . sanitize_key($typography_id) . '}}';
                }
                
                $applied_count++;
            }
        }

        $saved = $this->save_elementor_data($page_id, $data);
        if (is_wp_error($saved)) {
            return new Tool_Result(false, $saved->get_error_message());
        }

        $this->regenerate_css($page_id);

        return new Tool_Result(
            true,
            sprintf(__('Global styles applied to %d elements', 'wp-agent-core'), $applied_count),
            ['applied_count' => $applied_count]
        );
    }

    /**
     * Optimize performance
     */
    private function optimize_performance(array $input): Tool_Result {
        $page_id = absint($input['page_id'] ?? 0);
        $optimizations = $input['optimizations'] ?? [];

        if (!$page_id) {
            return new Tool_Result(false, __('Invalid page ID', 'wp-agent-core'));
        }

        $data = $this->get_elementor_data($page_id);
        if (is_wp_error($data)) {
            return new Tool_Result(false, $data->get_error_message());
        }

        $results = [];

        if (in_array('reduce_dom', $optimizations)) {
            $results['reduce_dom'] = $this->optimize_dom_structure($data);
        }

        if (in_array('lazy_load_images', $optimizations)) {
            $results['lazy_load_images'] = $this->enable_lazy_loading($data);
        }

        if (in_array('remove_unused_widgets', $optimizations)) {
            $results['remove_unused_widgets'] = $this->remove_hidden_widgets($data);
        }

        $saved = $this->save_elementor_data($page_id, $data);
        if (is_wp_error($saved)) {
            return new Tool_Result(false, $saved->get_error_message());
        }

        $this->regenerate_css($page_id);

        return new Tool_Result(
            true,
            __('Performance optimizations applied', 'wp-agent-core'),
            $results
        );
    }

    /**
     * Optimize DOM structure
     */
    private function optimize_dom_structure(array &$data): array {
        $removed = 0;
        
        // Remove empty containers
        $this->remove_empty_containers($data, $removed);

        return ['empty_containers_removed' => $removed];
    }

    /**
     * Remove empty containers recursively
     */
    private function remove_empty_containers(array &$elements, int &$removed) {
        foreach ($elements as $index => &$element) {
            if ($element['elType'] === 'container' && empty($element['elements'])) {
                unset($elements[$index]);
                $removed++;
            } elseif (!empty($element['elements'])) {
                $this->remove_empty_containers($element['elements'], $removed);
            }
        }
        
        // Re-index array
        $elements = array_values($elements);
    }

    /**
     * Enable lazy loading for images
     */
    private function enable_lazy_loading(array &$data): array {
        $updated = 0;
        
        $this->apply_lazy_loading_recursive($data, $updated);

        return ['images_updated' => $updated];
    }

    /**
     * Apply lazy loading recursively
     */
    private function apply_lazy_loading_recursive(array &$elements, int &$updated) {
        foreach ($elements as &$element) {
            if ($element['elType'] === 'widget' && $element['widgetType'] === 'image') {
                $element['settings']['lazy_load'] = 'yes';
                $updated++;
            }
            
            if (!empty($element['elements'])) {
                $this->apply_lazy_loading_recursive($element['elements'], $updated);
            }
        }
    }

    /**
     * Remove hidden widgets
     */
    private function remove_hidden_widgets(array &$data): array {
        $removed = 0;
        
        $this->remove_hidden_recursive($data, $removed);

        return ['hidden_widgets_removed' => $removed];
    }

    /**
     * Remove hidden widgets recursively
     */
    private function remove_hidden_recursive(array &$elements, int &$removed) {
        foreach ($elements as $index => &$element) {
            if ($element['elType'] === 'widget' && 
                !empty($element['settings']['_hide']) && 
                $element['settings']['_hide'] === 'yes') {
                unset($elements[$index]);
                $removed++;
            } elseif (!empty($element['elements'])) {
                $this->remove_hidden_recursive($element['elements'], $removed);
            }
        }
        
        $elements = array_values($elements);
    }

    /**
     * Create section template
     */
    private function create_section_template(array $input): Tool_Result {
        $template_type = sanitize_text_field($input['template_type'] ?? 'hero');
        $style_preset = sanitize_text_field($input['style_preset'] ?? 'modern');
        $save_as_template = !empty($input['save_as_template']);

        // Generate template structure based on type and style
        $template_data = $this->generate_template_structure($template_type, $style_preset);

        if ($save_as_template) {
            // Save as Elementor template
            $template_id = $this->save_as_elementor_template($template_data, $template_type);
            
            if (is_wp_error($template_id)) {
                return new Tool_Result(false, $template_id->get_error_message());
            }

            return new Tool_Result(
                true,
                sprintf(__('Template created and saved with ID: %d', 'wp-agent-core'), $template_id),
                ['template_id' => $template_id, 'type' => $template_type]
            );
        }

        return new Tool_Result(
            true,
            __('Template structure generated', 'wp-agent-core'),
            ['template_data' => $template_data, 'type' => $template_type, 'style' => $style_preset]
        );
    }

    /**
     * Generate template structure
     */
    private function generate_template_structure(string $type, string $style): array {
        // Template generation logic based on type and style
        // This would contain predefined structures for each template type
        return [
            'type' => $type,
            'style' => $style,
            'generated_at' => current_time('mysql')
        ];
    }

    /**
     * Save as Elementor template
     */
    private function save_as_elementor_template(array $data, string $type) {
        // Implementation to save as Elementor template
        // Requires Elementor Pro for some template types
        return new \WP_Error('not_implemented', __('Template saving not implemented', 'wp-agent-core'));
    }

    /**
     * Helper: Get Elementor data
     */
    private function get_elementor_data(int $page_id) {
        $cache_key = 'elementor_data_' . $page_id;
        
        if (isset(self::$elementor_data_cache[$cache_key])) {
            return self::$elementor_data_cache[$cache_key];
        }

        $data = get_post_meta($page_id, '_elementor_data', true);
        
        if (empty($data)) {
            // Return empty array for new pages
            return [];
        }

        $decoded = json_decode($data, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new \WP_Error('invalid_json', __('Invalid Elementor data format', 'wp-agent-core'));
        }

        self::$elementor_data_cache[$cache_key] = $decoded;
        return $decoded;
    }

    /**
     * Helper: Save Elementor data
     */
    private function save_elementor_data(int $page_id, array $data) {
        // Clear cache
        $cache_key = 'elementor_data_' . $page_id;
        unset(self::$elementor_data_cache[$cache_key]);

        $encoded = wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        if ($encoded === false) {
            return new \WP_Error('json_encode_error', __('Failed to encode Elementor data', 'wp-agent-core'));
        }

        update_post_meta($page_id, '_elementor_data', $encoded);
        
        // Update edit mode
        update_post_meta($page_id, '_elementor_edit_mode', 'edit');

        return true;
    }

    /**
     * Helper: Find element by ID recursively
     */
    private function find_element_by_id(array $elements, string $target_id): ?array {
        foreach ($elements as $element) {
            if (($element['id'] ?? '') === $target_id) {
                return $element;
            }

            if (!empty($element['elements'])) {
                $found = $this->find_element_by_id($element['elements'], $target_id);
                if ($found) {
                    return $found;
                }
            }
        }

        return null;
    }

    /**
     * Helper: Regenerate CSS
     */
    private function regenerate_css(int $page_id) {
        // Regenerate post CSS
        $css_file = new Post_CSS_File($page_id);
        $css_file->update();

        // Clear Elementor cache
        if (class_exists('\Elementor\Plugin')) {
            ElementorPlugin::instance()->files_manager->clear_cache();
        }

        // Clear WordPress cache
        wp_cache_delete($page_id, 'posts');
    }
}
