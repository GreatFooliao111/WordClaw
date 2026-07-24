<?php
/**
 * Unit Tests for Elementor Skill Compatibility
 * 
 * @package WP_Agent_Core
 * @subpackage Tests/Unit
 */

require_once dirname(__DIR__) . '/bootstrap.php';

class WP_Agent_Core_Elementor_Skill_Test extends WP_Agent_Core_Test_Case {
    
    /**
     * Test that Elementor skill detects when Elementor is not active
     */
    public function test_skill_detects_elementor_inactive() {
        // Ensure ELEMENTOR_VERSION is not defined (simulating inactive Elementor)
        if (defined('ELEMENTOR_VERSION')) {
            $this->markTestSkipped('Elementor is active on this site');
        }
        
        $skill = new WP_Agent_Core_Elementor_Skill();
        
        $result = $skill->execute('create_elementor_template', array(
            'title' => 'Test Template',
            'type' => 'page'
        ));
        
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Elementor plugin is not active', $result['error']);
    }
    
    /**
     * Test that Elementor skill has required tools
     */
    public function test_skill_has_required_tools() {
        $skill = new WP_Agent_Core_Elementor_Skill();
        
        $tools = $skill->get_tools();
        
        $this->assertIsArray($tools);
        $this->assertNotEmpty($tools);
        
        // Check for expected tool names
        $tool_names = array_map(function($tool) {
            return $tool['function']['name'];
        }, $tools);
        
        $this->assertContains('create_elementor_template', $tool_names);
        $this->assertContains('update_elementor_page', $tool_names);
        $this->assertContains('add_elementor_section', $tool_names);
        $this->assertContains('get_elementor_templates', $tool_names);
        $this->assertContains('duplicate_elementor_page', $tool_names);
    }
    
    /**
     * Test that skill returns proper description
     */
    public function test_skill_has_description() {
        $skill = new WP_Agent_Core_Elementor_Skill();
        
        $description = $skill->get_description();
        
        $this->assertIsString($description);
        $this->assertNotEmpty($description);
        $this->assertStringContainsString('Elementor', $description);
    }
    
    /**
     * Test that has_tool method works correctly
     */
    public function test_has_tool_method() {
        $skill = new WP_Agent_Core_Elementor_Skill();
        
        $this->assertTrue($skill->has_tool('create_elementor_template'));
        $this->assertTrue($skill->has_tool('update_elementor_page'));
        $this->assertFalse($skill->has_tool('nonexistent_tool'));
    }
}
