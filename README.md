# WP Agent Core 🚀

**The First Autonomous AI Web Designer & Operator for WordPress**

WP Agent Core transforms your WordPress site into an intelligent, self-managing ecosystem. Powered by advanced AI, it acts as a dedicated web designer, content strategist, and site operator capable of understanding natural language commands to build, design, optimize, and manage your entire website.

Built with a modular architecture, deep Elementor integration, and enterprise-grade security, WP Agent Core is ready for production environments.

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-8.0+-purple.svg)
![WordPress](https://img.shields.io/badge/WordPress-6.0+-blue.svg)
![Elementor](https://img.shields.io/badge/Elementor-3.6+-92003B.svg)
![License](https://img.shields.io/badge/license-GPLv2-green.svg)

---

## ✨ Key Features

### 🎨 Advanced Elementor AI Designer
Forget simple chatbots. WP Agent Core includes a **40+ Atomic Element Library** and a **Visual AI Engine** that allows it to:
- **Build Complex Layouts:** Create nested Flexbox/Grid containers, sections, and columns with pixel-perfect precision.
- **Dynamic Content:** Generate posts, product grids, archives, and dynamic tags automatically.
- **Responsive Mastery:** Automatically apply mobile/tablet breakpoints and optimize layouts for all devices.
- **Pro Features:** Support for Theme Builder (Headers/Footers), Forms with conditional logic, Loop Grids, and Custom CSS/HTML.
- **Visual Intelligence:** Analyze existing pages, suggest UX improvements, and auto-generate harmonious color palettes and typography.

### 🧠 Autonomous Agent Runtime
- **Natural Language Understanding:** Execute complex workflows like "Create a landing page for our new product with a hero section, features grid, and contact form."
- **Memory & Learning:** Remembers your design preferences, brand voice, and past decisions to provide increasingly personalized results.
- **Task Scheduling:** Automate routine tasks like SEO audits, content publishing, image optimization, and backups via WP-Cron.
- **Self-Healing:** Detects errors, attempts automatic fixes, and rolls back changes if critical issues arise.

### 🛡️ Enterprise-Grade Security
- **Encrypted Storage:** API keys are encrypted using WordPress `AUTH_KEY`.
- **Capability Checks:** Strict role-based access control for all operations.
- **Nonce Verification:** CSRF protection on all state-changing actions.
- **Audit Logs:** Complete changelog of every modification with one-click rollback.
- **Sanitization & Escaping:** Rigorous input validation and output escaping following WordPress best practices.

### 🌍 Multilingual & RTL Ready
- **Native Support:** Fully translated into **English**, **Chinese (中文)**, and **Persian (فارسی)**.
- **RTL UI:** Complete right-to-left interface support for Persian and Arabic users.
- **Language-Aware AI:** The agent generates content in your preferred language, adapting tone and style naturally.

---

## 📦 What's Inside?

### Atomic Element Library (40+ Elements)
| Category | Elements |
| :--- | :--- |
| **Structure** | Container (Flex/Grid), Section, Column, Inner Section |
| **Basic** | Heading, Text Editor, Image, Video, Button, Icon, Divider, Spacer |
| **Advanced** | Icon Box, Image Box, Counter, Progress Bar, Testimonial, Toggle, Accordion, Tabs |
| **Media** | Image Gallery, Image Carousel, Slides, Audio, Google Maps |
| **Forms** | Form (Conditional Logic), Newsletter, Search Form, Price Table |
| **Dynamic** | Posts, Portfolio, Loop Grid, Archive, Site Logo, Site Title, Author Info, Featured Image |
| **WooCommerce** | Product, Products Grid, Add to Cart, Menu Cart, WooCommerce Pages |
| **Developer** | HTML Custom, Shortcode, Custom CSS, JavaScript Embed |
| **Theme Builder** | Header, Footer, Single Post, Archive, 404 Page, Search Results |

### Core Modules
- **Gateway Layer:** Handles REST API, Admin, and Webhook requests with rate limiting.
- **Agent Runtime:** Decision-making loop with chain-of-thought reasoning.
- **Memory System:** Persistent storage (`wp_agent_memory`) with semantic search capabilities.
- **Cron Manager:** Task queue with retry logic, exponential backoff, and status tracking.
- **Design System:** Atomic design principles (Atoms → Molecules → Organisms → Templates).

---

## 🚀 Quick Start

### Requirements
- **WordPress:** 6.0 or higher
- **PHP:** 8.0 or higher
- **Database:** MySQL 5.7+ or MariaDB 10.3+
- **Extensions:** OpenSSL, JSON, MBString
- **Recommended:** Elementor 3.6+ (Free or Pro) for full design capabilities.

### Installation

1. **Download:** Clone the repository or download the ZIP file.
   ```bash
   git clone https://github.com/yourusername/wp-agent-core.git
   ```
2. **Upload:** Move the `wp-agent-core` folder to your `wp-content/plugins/` directory.
3. **Activate:** Go to **WordPress Admin > Plugins** and activate "WP Agent Core".
4. **Setup:** Navigate to **WP Agent > Settings**, enter your AI API Key (OpenAI, Anthropic, Gemini, etc.), and save.
5. **Start Chatting:** Open the **WP Agent** menu and start giving commands!

---

## 💡 Usage Examples

### 1. Create a Landing Page
> "Create a new page called 'Summer Sale'. Add a hero section with a background image, a headline 'Up to 50% Off', and a 'Shop Now' button. Below that, add a 3-column feature grid describing our benefits."

### 2. Design with Elementor
> "Edit the 'Home' page. Replace the current header with a transparent sticky header. Add a full-width container with a grid layout containing an image on the left and text on the right. Make it responsive so it stacks on mobile."

### 3. Automated SEO Audit
> "Run an SEO audit on all blog posts published last month. Check for missing meta descriptions, alt text, and heading hierarchy. Generate a report and fix any critical issues automatically."

### 4. Dynamic Content Generation
> "Create a 'Latest News' section using the Loop Grid widget. Display the last 5 posts with featured images, titles, and excerpts. Style it with a modern card design and hover effects."

### 5. Multilingual Content
> (In Persian) "یک بخش نظرات مشتریان با سه کارت نظر مثبت ایجاد کن. از آیکون‌های ستاره استفاده کن و رنگ پس‌زمینه را آبی ملایم قرار بده."

---

## 🏗️ Architecture Overview

```mermaid
graph TD
    A[User Input] --> B(Gateway Layer)
    B --> C{Auth & Validation}
    C -->|Valid| D[Agent Runtime]
    D --> E[Memory System]
    D --> F[Skill Selector]
    F --> G[Elementor Skill]
    F --> H[Content Skill]
    F --> I[Settings Skill]
    G --> J[Atomic Library]
    J --> K[JSON Generator]
    K --> L[WordPress DB]
    E --> M[Context Compaction]
    M --> D
```

---

## 🧪 Testing

WP Agent Core includes a comprehensive test suite to ensure reliability and security.

### Run Tests
```bash
# Set up environment
export WP_TESTS_DIR=/tmp/wordpress-develop/tests/phpunit

# Run all tests
phpunit

# Run specific suite
phpunit tests/unit/test-elementor-atomic.php
phpunit tests/rest/test-permissions.php

# Generate coverage report
phpunit --coverage-html ./coverage-report
```

### Test Coverage
- **Unit Tests:** Activation, Skills, Memory, Cron.
- **Integration Tests:** Elementor rendering, REST API flows.
- **Security Tests:** Nonce verification, Capability checks, SQL injection prevention.
- **Compatibility Tests:** Multisite, RTL, PHP versions.

---

## 📚 Documentation

- **[Elementor Integration Guide](wp-agent-core/docs/elementor-integration-guide.md)** - Deep dive into Elementor capabilities.
- **[Atomic Elements Guide](wp-agent-core/docs/atomic-elements-guide.md)** - Full list of supported elements and parameters.
- **[Security Best Practices](wp-agent-core/docs/security-guide.md)** - How we keep your site safe.
- **[Developer API](wp-agent-core/docs/developer-api.md)** - Extending skills and adding custom providers.
- **[Persian Documentation](wp-agent-core/docs/elementor-advanced-features-fa.md)** - مستندات کامل فارسی.
- **[Release Audit](wp-agent-core/docs/release-audit.md)** - Comprehensive security and code audit.
- **[Release Readiness](wp-agent-core/docs/release-readiness.md)** - Pre-release verification report.

---

## 🔒 Security Considerations

We take security seriously. WP Agent Core implements:
- **Least Privilege Principle:** Agents only request necessary permissions.
- **Data Encryption:** Sensitive data encrypted at rest.
- **Audit Trails:** Every action is logged and reversible.
- **Rate Limiting:** Prevents abuse of API endpoints.
- **Input Validation:** Strict sanitization of all user inputs.

*Note: Always backup your site before enabling fully autonomous modes.*

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:
1. Fork the repository.
2. Create a feature branch (`git checkout -b feature/amazing-feature`).
3. Commit your changes (`git commit -m 'Add amazing feature'`).
4. Push to the branch (`git push origin feature/amazing-feature`).
5. Open a Pull Request.

**Coding Standards:** We follow [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/). Please ensure your code passes PHPCS checks.

---

## 📄 License

WP Agent Core is licensed under the **GPL v2 or later**.

```
This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.
```

---

## 🙏 Credits

- **Core Developer:** حسین وطن‌دوست - Hossein Vatandoust
- **insta:** @h.vatan.doust
- **Inspired by:** OpenClaw Architecture, WordPress Core, Elementor API.
- **Contributors:** See the [Contributors Graph](https://github.com/yourusername/wp-agent-core/graphs/contributors).

---

## 📞 Support & Community

- **Issues:** Report bugs on the [GitHub Issues](https://github.com/yourusername/wp-agent-core/issues) page.
- **Discussions:** Join the conversation in [GitHub Discussions](https://github.com/yourusername/wp-agent-core/discussions).
- **Documentation:** Visit our [Wiki](https://github.com/yourusername/wp-agent-core/wiki).

---

**Built with ❤️ for the WordPress Community.**
