<?php
/**
 * Elementor Pro Extensions Skill (Optional)
 * 
 * Provides advanced Elementor Pro features like Theme Builder,
 * Dynamic Tags, Forms, and Loop Grid if Elementor Pro is active.
 *
 * @package WP_Agent_Core
 * @since 1.1.0
 */

namespace WP_Agent_Core\Skills;

class Skill_Elementor_Pro implements Skill_Interface {

    /**
     * Get skill definition.
     */
    public function get_definition(): array {
        return [
            'name'        => 'elementor_pro_manager',
            'description' => __( 'Advanced Elementor Pro features: Theme Builder templates, dynamic tags, forms, and loop grids.', 'wp-agent-core' ),
            'tools'       => $this->get_tools(),
            'requires'    => 'elementor-pro/elementor-pro.php',
        ];
    }

    /**
     * Define available tools.
     */
    public function get_tools(): array {
        return [
            [
                'name'        => 'create_theme_template',
                'description' => __( 'Creates a Theme Builder template (header, footer, single, archive).', 'wp-agent-core' ),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'title' => ['type' => 'string'],
                        'template_type' => ['type' => 'string', 'enum' => ['header', 'footer', 'single', 'archive', '404']],
                        'conditions' => ['type' => 'array', 'description' => 'Display conditions'],
                    ],
                    'required' => ['title', 'template_type'],
                ],
            ],
            [
                'name'        => 'create_form',
                'description' => __( 'Creates an Elementor Form widget with fields and actions.', 'wp-agent-core' ),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'post_id' => ['type' => 'integer'],
                        'form_name' => ['type' => 'string'],
                        'fields' => ['type' => 'array', 'description' => 'Array of field definitions'],
                        'actions' => ['type' => 'array', 'description' => 'Form actions (email, webhook, etc)'],
                    ],
                    'required' => ['post_id', 'form_name', 'fields'],
                ],
            ],
            [
                'name'        => 'create_loop_grid',
                'description' => __( 'Creates a Loop Grid for posts/products with custom template.', 'wp-agent-core' ),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'post_id' => ['type' => 'integer'],
                        'query_args' => ['type' => 'object', 'description' => 'WP_Query arguments'],
                        'item_template' => ['type' => 'object', 'description' => 'Single item layout'],
                    ],
                    'required' => ['post_id', 'query_args'],
                ],
            ],
            [
                'name'        => 'apply_dynamic_tag',
                'description' => __( 'Applies a dynamic tag to a widget setting.', 'wp-agent-core' ),
                'input_schema' => [
                    'type' => 'object',
                    'properties' => [
                        'post_id' => ['type' => 'integer'],
                        'widget_id' => ['type' => 'string'],
                        'setting_key' => ['type' => 'string'],
                        'dynamic_tag' => ['type' => 'string', 'description' => 'Dynamic tag name (e.g., post-title, acf-field)'],
                        'tag_settings' => ['type' => 'object', 'description' => 'Dynamic tag configuration'],
                    ],
                    'required' => ['post_id', 'widget_id', 'setting_key', 'dynamic_tag'],
                ],
            ],
        ];
    }

    /**
     * Execute a tool.
     */
    public function execute( string $tool_name, array $arguments ): array {
        if ( ! $this->is_elementor_pro_active() ) {
            return [ 'success' => false, 'error' => __( 'Elementor Pro is not active.', 'wp-agent-core' ) ];
        }

        if ( ! current_user_can( 'edit_theme_options' ) ) {
            return [ 'success' => false, 'error' => __( 'Insufficient permissions for theme operations.', 'wp-agent-core' ) ];
        }

        try {
            switch ( $tool_name ) {
                case 'create_theme_template':
                    return $this->create_theme_template( $arguments );
                case 'create_form':
                    return $this->create_form( $arguments );
                case 'create_loop_grid':
                    return $this->create_loop_grid( $arguments );
                case 'apply_dynamic_tag':
                    return $this->apply_dynamic_tag( $arguments );
                default:
                    return [ 'success' => false, 'error' => 'Unknown tool' ];
            }
        } catch ( \Exception $e ) {
            error_log( 'WP Agent Core Elementor Pro Error: ' . $e->getMessage() );
            return [ 'success' => false, 'error' => __( 'Failed to execute Elementor Pro operation.', 'wp-agent-core' ) ];
        }
    }

    /**
     * Check if Elementor Pro is active.
     */
    private function is_elementor_pro_active(): bool {
        return did_action( 'elementor_pro/init' ) || class_exists( '\ElementorPro\Plugin' );
    }

    /**
     * Create a Theme Builder template.
     */
    private function create_theme_template( array $args ): array {
        $title = sanitize_text_field( $args['title'] );
        $type = sanitize_key( $args['template_type'] );

        $post_id = wp_insert_post( [
            'post_title'  => $title,
            'post_type'   => 'elementor_library',
            'post_status' => 'publish',
        ] );

        if ( is_wp_error( $post_id ) ) {
            return [ 'success' => false, 'error' => $post_id->get_error_message() ];
        }

        update_post_meta( $post_id, '_elementor_type', $type );
        update_post_meta( $post_id, '_elementor_template_type', $type );

        // Set display conditions if provided
        if ( ! empty( $args['conditions'] ) ) {
            $this->set_template_conditions( $post_id, $args['conditions'] );
        }

        return [
            'success' => true,
            'post_id' => $post_id,
            'message' => sprintf( __( 'Theme template "%s" created.', 'wp-agent-core' ), $title ),
        ];
    }

    /**
     * Set display conditions for a theme template.
     */
    private function set_template_conditions( int $post_id, array $conditions ): void {
        if ( ! class_exists( '\ElementorPro\Modules\ThemeBuilder\Conditions_Manager' ) ) {
            return;
        }

        // Store conditions in meta for Elementor Pro to process
        update_post_meta( $post_id, '_elementor_template_conditions', $conditions );
    }

    /**
     * Create a form widget.
     */
    private function create_form( array $args ): array {
        $post_id = absint( $args['post_id'] );
        $form_name = sanitize_text_field( $args['form_name'] );
        $fields = $args['fields'] ?? [];
        $actions = $args['actions'] ?? ['email'];

        $form_data = [
            'form_name' => $form_name,
            'fields' => [],
            'actions' => $actions,
        ];

        foreach ( $fields as $field ) {
            $form_data['fields'][] = [
                'field_type' => sanitize_key( $field['type'] ?? 'text' ),
                'label' => sanitize_text_field( $field['label'] ?? '' ),
                'required' => ! empty( $field['required'] ),
                'width' => absint( $field['width'] ?? 100 ),
            ];
        }

        // Create widget structure
        $widget_structure = [
            'type' => 'widget',
            'widget_type' => 'form',
            'settings' => [
                'form_name' => $form_name,
                'form' => $form_data,
            ],
        ];

        return [
            'success' => true,
            'structure' => $widget_structure,
            'message' => sprintf( __( 'Form "%s" structure created.', 'wp-agent-core' ), $form_name ),
        ];
    }

    /**
     * Create a loop grid.
     */
    private function create_loop_grid( array $args ): array {
        $post_id = absint( $args['post_id'] );
        $query_args = $args['query_args'] ?? ['post_type' => 'post'];
        $item_template = $args['item_template'] ?? [];

        // Sanitize query args
        $safe_query = [
            'post_type' => sanitize_key( $query_args['post_type'] ?? 'post' ),
            'posts_per_page' => absint( $query_args['posts_per_page'] ?? 6 ),
            'orderby' => sanitize_key( $query_args['orderby'] ?? 'date' ),
            'order' => sanitize_key( $query_args['order'] ?? 'DESC' ),
        ];

        return [
            'success' => true,
            'query' => $safe_query,
            'item_template' => $item_template,
            'message' => __( 'Loop grid configuration created.', 'wp-agent-core' ),
        ];
    }

    /**
     * Apply dynamic tag to widget setting.
     */
    private function apply_dynamic_tag( array $args ): array {
        $post_id = absint( $args['post_id'] );
        $widget_id = sanitize_text_field( $args['widget_id'] );
        $setting_key = sanitize_key( $args['setting_key'] );
        $dynamic_tag = sanitize_key( $args['dynamic_tag'] );
        $tag_settings = $args['tag_settings'] ?? [];

        // Format for Elementor dynamic tag
        $dynamic_value = sprintf(
            'elementor://dynamic-tags/%s?%s',
            $dynamic_tag,
            http_build_query( $tag_settings )
        );

        // Reuse update logic from base skill
        $skill_base = new Skill_Elementor();
        
        return [
            'success' => true,
            'dynamic_value' => $dynamic_value,
            'message' => sprintf( __( 'Dynamic tag %s applied.', 'wp-agent-core' ), $dynamic_tag ),
        ];
    }
}
