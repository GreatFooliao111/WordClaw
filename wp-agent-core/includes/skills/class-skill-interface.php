<?php
/**
 * Skill Interface
 * 
 * Defines the contract for all skills/modules.
 * 
 * @package WP_Agent_Core
 * @since 1.0.0
 */

namespace WP_Agent_Core\Skills;

use WP_Agent_Core\Runtime\Tool_Result;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

interface Skill_Interface {
    
    /**
     * Get skill identifier.
     * 
     * @return string Unique skill ID.
     */
    public function get_id(): string;
    
    /**
     * Get skill name (translatable).
     * 
     * @return string Skill name.
     */
    public function get_name(): string;
    
    /**
     * Get skill description (translatable).
     * 
     * @return string Skill description.
     */
    public function get_description(): string;
    
    /**
     * Check if skill is available.
     * 
     * @return bool True if skill can be used.
     */
    public function is_available(): bool;
    
    /**
     * Get available tools with JSON schema.
     * 
     * @return array Array of tool definitions.
     */
    public function get_tools(): array;
    
    /**
     * Check if skill has a specific tool.
     * 
     * @param string $tool_name Tool name to check.
     * @return bool True if tool exists.
     */
    public function has_tool( string $tool_name ): bool;
    
    /**
     * Execute a tool.
     * 
     * @param string $tool_name Tool name to execute.
     * @param array  $input Tool input arguments.
     * @return Tool_Result Execution result with success status and data/error.
     */
    public function execute_tool( string $tool_name, array $input ): Tool_Result;
}
