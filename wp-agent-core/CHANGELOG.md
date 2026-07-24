# Changelog

All notable changes to WP Agent Core will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Advanced Elementor Pro skill with Theme Builder, Forms, and Dynamic Tags support
- Elementor integration guide (English and Persian)
- `duplicate_section` tool for copying containers
- `generate_summary()` method for page structure analysis

### Changed
- Updated skill interface to use namespaced `Skill_Interface`
- Improved Elementor skill with better error handling
- Enhanced responsive style application with proper suffix mapping

### Fixed
- Elementor CSS regeneration after widget updates
- Grid container default settings

## [1.1.0] - 2024-01-24

### Added
- **Elementor Flexbox Containers** full support
- **Elementor Grid Containers** support
- `create_page_structure` tool with nested container support
- `analyze_page_structure` tool with semantic analysis
- `update_widget_content` tool for targeted edits
- `apply_responsive_style` tool for mobile/tablet styles
- Elementor Pro extension skill (optional)
- Default widget settings library (8 widget types)
- Recursive element tree builder
- CSS regeneration after modifications

### Changed
- Minimum Elementor version: 3.6.0 (for containers)
- Improved error messages with translations
- Enhanced security checks for Elementor operations

### Fixed
- Graceful degradation when Elementor is inactive
- Proper JSON encoding/decoding for Elementor data
- Widget identifier matching logic

## [1.0.0] - 2024-01-20

### Added
- Initial release
- Gateway layer for REST API and webhooks
- Agent Runtime with decision loop
- Memory system with wp_agent_memory table
- Cron module with task queue
- Content management skill
- Elementor basic skill
- Settings management skill
- Multilingual support (EN, FA, ZH)
- RTL UI support
- AI provider abstraction (OpenAI, Anthropic, Gemini)
- Admin chat interface
- Encrypted API key storage
- Nonce verification and capability checks
- Change log for rollbacks
- Comprehensive test suite

---

*For more information, see the [README.md](README.md) and [docs/](docs/) folder.*
