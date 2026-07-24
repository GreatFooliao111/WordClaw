# WP Agent Core

A professional, production-grade WordPress plugin that functions as a lightweight autonomous AI agent running inside WordPress. Similar in spirit to OpenClaw's architecture (Gateway + Agent Runtime + Skills + Cron + Memory), it empowers WordPress editors and Elementor users to create, modify, optimize, and manage content through a powerful AI-driven agent.

## Features

### 🏗️ Architecture

- **Gateway Layer**: Receives requests from WordPress admin panel, REST API routes, and external webhooks
- **Agent Runtime**: Decision-making loop with structured tool calls and step-by-step reasoning
- **Skills Layer**: Modular, extendable modules with JSON input/output schemas

### 🛠️ Core Skills

1. **Content Management**
   - Create, edit, delete posts and pages
   - Manage categories, tags, and metadata
   - SEO field optimization

2. **Elementor Integration**
   - Create and edit templates
   - Add sections and widgets
   - Duplicate pages with Elementor data

3. **Site Settings**
   - General WordPress settings
   - Menu management
   - Widget management
   - Plugin installation/activation

### 🧠 Memory & Learning

- Persistent memory stored in `wp_agent_memory` table
- Session-based conversation history
- Keyword-based search for pattern recognition
- Context compaction for efficient prompting

### ⏰ Scheduling & Autonomy

- WP-Cron integration with real server cron option
- Task queue with pending/running/done/failed states
- Scheduled tasks: SEO audits, content publishing, backups
- Retry support with full execution logs

### 🔒 Security

- WordPress nonce verification
- Capability checks for all operations
- Approval gate for high-risk operations
- Encrypted API key storage
- Complete reversible change log

### 🌍 Multilingual Support

- Full support for English, Chinese (中文), and Persian (فارسی)
- RTL rendering for Persian
- Language-specific system prompts
- Independent conversation language selection

## Installation

1. Upload the `wp-agent-core` folder to `/wp-content/plugins/`
2. Activate the plugin through WordPress admin
3. Navigate to **AI Agent → Settings**
4. Enter your AI API key (OpenAI, Anthropic, or Google Gemini)
5. Start chatting!

## Zero-Config Onboarding

After activation, you only need to:
1. Enter an AI API key
2. Select your provider
3. Click "Save Settings"

The plugin automatically:
- Validates the connection
- Scans your site structure
- Enables relevant skills
- Displays the chat interface

## Usage

### Chat Interface

Navigate to **AI Agent → Chat** to interact with the agent. Example commands:

```
Create a new blog post about AI trends
Show me my recent posts
Optimize my latest post for SEO
What is my site status?
Add a hero section to my homepage
```

### REST API

The plugin exposes REST endpoints for external integration:

```bash
POST /wp-json/wp-agent/v1/chat
{
    "message": "Create a new post",
    "session_id": "unique-session-id"
}
```

### External Tools (n8n, etc.)

Connect external automation tools via webhooks:

```json
{
    "message": "Run SEO audit",
    "session_id": "webhook-session"
}
```

## Database Tables

The plugin creates three tables on activation:

- `wp_agent_memory`: Conversation history and interactions
- `wp_agent_tasks`: Scheduled task queue
- `wp_agent_changelog`: Reversible change log

## Developer Documentation

### Adding Custom Skills

```php
add_filter('wp_agent_core_skills', function($skills) {
    $skills['my_custom_skill'] = new My_Custom_Skill();
    return $skills;
});
```

### Skill Interface

```php
class My_Custom_Skill implements WP_Agent_Core_Skill_Interface {
    public function get_name() { return 'my_skill'; }
    public function get_description() { return 'Description'; }
    public function get_tools() { return array(...); }
    public function has_tool($name) { return in_array($name, $tools); }
    public function execute($tool_name, $arguments) { ... }
}
```

### Custom Tasks

```php
add_filter('wp_agent_core_custom_task', function($result, $action, $params) {
    // Your custom task logic
    return $result;
}, 10, 3);
```

## Supported AI Providers

- **OpenAI**: GPT-4, GPT-4o, GPT-4o-mini
- **Anthropic**: Claude 3 Haiku, Sonnet, Opus
- **Google**: Gemini 2.0 Flash

## Requirements

- WordPress 6.0+
- PHP 8.0+
- OpenSSL extension (for API key encryption)
- WordPress REST API enabled

## File Structure

```
wp-agent-core/
├── wp-agent-core.php          # Main plugin file
├── includes/
│   ├── gateway/
│   │   └── class-gateway.php  # Request handling
│   ├── runtime/
│   │   └── class-runtime.php  # Agent decision loop
│   ├── skills/
│   │   ├── class-skill-interface.php
│   │   ├── class-content-skill.php
│   │   ├── class-elementor-skill.php
│   │   └── class-settings-skill.php
│   ├── memory/
│   │   └── class-memory.php   # Memory management
│   ├── cron/
│   │   └── class-cron.php     # Task scheduling
│   └── providers/
│       ├── class-provider-interface.php
│       ├── class-openai-provider.php
│       ├── class-anthropic-provider.php
│       └── class-gemini-provider.php
├── templates/
│   ├── admin-settings.php
│   ├── admin-chat.php
│   └── admin-logs.php
├── assets/
│   ├── css/admin.css
│   └── js/admin.js
└── languages/
    └── wp-agent-core.pot
```

## Security Considerations

1. **API Key Encryption**: Keys are encrypted using WordPress AUTH_KEY
2. **Capability Checks**: All operations verify user permissions
3. **Nonce Verification**: Forms and AJAX requests use nonces
4. **Approval Gate**: High-risk operations require confirmation
5. **Change Log**: All modifications are logged for rollback

## License

GPL v2 or later

## Support

For issues and feature requests, please visit our support page.

---

**Version**: 1.0.0  
**Author**: WP Agent Core Team  
**License**: GPL v2+
