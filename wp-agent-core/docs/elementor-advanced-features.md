# Elementor Advanced Features Guide

## Overview

WP Agent Core now includes comprehensive Elementor integration with advanced capabilities for professional page building. This guide covers all available features and how to use them effectively.

## Table of Contents

1. [Advanced Container System](#advanced-container-system)
2. [Responsive Design](#responsive-design)
3. [Widget Library](#widget-library)
4. [Performance Optimization](#performance-optimization)
5. [Accessibility Analysis](#accessibility-analysis)
6. [Elementor Pro Features](#elementor-pro-features)

---

## Advanced Container System

### Flexbox Containers

Create flexible layouts with full control over direction, wrapping, and alignment:

```json
{
  "tool": "create_advanced_container",
  "input": {
    "page_id": 123,
    "container_type": "flex",
    "structure": {
      "direction": "row",
      "wrap": "wrap",
      "justify_content": "space-between",
      "align_items": "center",
      "gap": "20px"
    },
    "content": [
      {
        "type": "widget",
        "widget_type": "heading",
        "text": "Welcome to Our Site"
      },
      {
        "type": "widget", 
        "widget_type": "button",
        "text": "Get Started",
        "url": "/contact"
      }
    ]
  }
}
```

### Grid Containers

Create complex grid layouts:

```json
{
  "tool": "create_advanced_container",
  "input": {
    "page_id": 123,
    "container_type": "grid",
    "structure": {
      "columns": 3,
      "rows": 2,
      "gap": "30px"
    },
    "global_colors": true,
    "global_typography": true
  }
}
```

### Nested Containers

Build complex hierarchies by specifying a parent container:

```json
{
  "tool": "create_advanced_container",
  "input": {
    "page_id": 123,
    "container_type": "flex",
    "parent_id": "container-abc123",
    "structure": {
      "direction": "column",
      "gap": "15px"
    }
  }
}
```

---

## Responsive Design

Apply different styles for tablet and mobile breakpoints:

```json
{
  "tool": "apply_responsive_design",
  "input": {
    "page_id": 123,
    "element_id": "container-xyz789",
    "breakpoint": "mobile",
    "changes": {
      "flex_direction": "column",
      "width": "100%",
      "padding": "10px",
      "font_size": "14px"
    }
  }
}
```

Supported breakpoints:
- `tablet` - For tablet devices (768px - 1024px)
- `mobile` - For mobile devices (< 768px)

---

## Widget Library

### Available Widgets

| Widget Type | Description | Key Settings |
|------------|-------------|--------------|
| `heading` | Text headings H1-H6 | title, size, align |
| `button` | Clickable buttons | text, link, size, align |
| `image` | Images with alt text | image, size, align, alt |
| `icon-box` | Icon with title/description | selected_icon, title_text, description_text |
| `text-editor` | Rich text content | editor (HTML allowed) |
| `spacer` | Vertical spacing | space (height) |
| `divider` | Horizontal lines | weight, style, color |
| `google_maps` | Embedded maps | address, zoom, height |

### Adding Widgets to Containers

```json
{
  "tool": "add_widget_to_container",
  "input": {
    "page_id": 123,
    "container_id": "container-abc123",
    "widget_type": "icon-box",
    "settings": {
      "selected_icon": "fas fa-star",
      "title_text": "Premium Quality",
      "description_text": "We provide the best service"
    },
    "position": 0,
    "animations": {
      "entrance_animation": "fadeInUp",
      "entrance_animation_duration": "1s"
    }
  }
}
```

---

## Performance Optimization

Automatically optimize pages for better performance:

```json
{
  "tool": "optimize_performance",
  "input": {
    "page_id": 123,
    "optimizations": [
      "reduce_dom",
      "lazy_load_images",
      "remove_unused_widgets"
    ]
  }
}
```

### Available Optimizations

| Optimization | Description | Impact |
|-------------|-------------|--------|
| `reduce_dom` | Remove empty containers | High |
| `lazy_load_images` | Enable lazy loading for images | Medium |
| `remove_unused_widgets` | Remove hidden widgets | Low |
| `minify_css` | Minify inline CSS | Medium |
| `optimize_fonts` | Optimize font loading | Medium |

---

## Accessibility Analysis

Analyze pages for accessibility issues:

```json
{
  "tool": "analyze_page_structure",
  "input": {
    "page_id": 123,
    "include_performance": true,
    "include_accessibility": true
  }
}
```

### Response Example

```json
{
  "success": true,
  "data": {
    "total_elements": 45,
    "containers": ["container-1", "container-2"],
    "widgets": {
      "heading": 5,
      "button": 3,
      "image": 8
    },
    "depth_levels": 4,
    "performance": {
      "dom_elements": 45,
      "recommendation": "DOM structure is optimized",
      "estimated_load_impact": "low"
    },
    "accessibility": {
      "issues": [],
      "warnings": [
        {
          "type": "warning",
          "message": "2 images missing alt text"
        }
      ],
      "score": 90
    }
  }
}
```

---

## Elementor Pro Features

⚠️ **Requires Elementor Pro**

### Theme Builder Templates

Create headers, footers, and other theme templates:

```json
{
  "tool": "create_theme_builder_template",
  "input": {
    "template_type": "header",
    "display_conditions": [
      {
        "type": "site-wide",
        "include": true
      }
    ],
    "structure": {
      // Template structure
    }
  }
}
```

Supported template types:
- `header` - Site header
- `footer` - Site footer
- `single-post` - Single post layout
- `single-page` - Single page layout
- `archive` - Archive pages
- `404` - Error page
- `product` - WooCommerce product page
- `product-archive` - WooCommerce shop page

### Dynamic Forms

Create advanced forms with conditional logic:

```json
{
  "tool": "create_dynamic_form",
  "input": {
    "form_name": "Contact Form",
    "fields": [
      {
        "type": "text",
        "label": "Name",
        "required": true
      },
      {
        "type": "email",
        "label": "Email",
        "required": true
      },
      {
        "type": "textarea",
        "label": "Message"
      }
    ],
    "actions_after_submit": ["email", "redirect"],
    "conditional_logic": [
      {
        "field": "name",
        "condition": "is_not_empty",
        "action": "show_field",
        "target": "message"
      }
    ]
  }
}
```

### Loop Grid

Create dynamic post/product grids:

```json
{
  "tool": "create_loop_grid",
  "input": {
    "query_type": "posts",
    "layout": "grid",
    "columns": 3,
    "posts_per_page": 9,
    "template_structure": {
      // Item template
    }
  }
}
```

### Dynamic Tags

Apply dynamic content to elements:

```json
{
  "tool": "apply_dynamic_tags",
  "input": {
    "page_id": 123,
    "element_id": "heading-abc",
    "field": "title",
    "dynamic_tag": "post-title",
    "settings": {}
  }
}
```

Common dynamic tags:
- `post-title` - Current post title
- `post-content` - Post content
- `author-name` - Post author name
- `site-logo` - Site logo
- `site-title` - Site title
- `current-date` - Current date

### Custom CSS

Add custom CSS to elements (Pro feature):

```json
{
  "tool": "add_custom_css",
  "input": {
    "page_id": 123,
    "element_id": "container-xyz",
    "css_code": "background: linear-gradient(45deg, #ff6b6b, #4ecdc4); border-radius: 10px;",
    "scope": "element"
  }
}
```

---

## Best Practices

### 1. Use Global Styles

Always prefer global colors and typography for consistency:

```json
{
  "tool": "apply_global_styles",
  "input": {
    "page_id": 123,
    "element_ids": ["container-1", "container-2"],
    "color_id": "accent",
    "typography_id": "heading"
  }
}
```

### 2. Optimize for Mobile First

Start with mobile styles, then enhance for larger screens.

### 3. Keep DOM Shallow

Avoid deeply nested containers (> 5 levels) for better performance.

### 4. Use Semantic Headings

Ensure proper heading hierarchy (H1 → H2 → H3).

### 5. Add Alt Text

Always provide alt text for images for accessibility.

---

## Troubleshooting

### Common Issues

#### "Elementor not available"
- Ensure Elementor plugin is installed and activated
- Check minimum version requirement (3.6.0+)

#### "Container not found"
- Verify the container ID is correct
- Use `analyze_page_structure` to get valid IDs

#### "Pro feature requires Elementor Pro"
- Some features require Elementor Pro license
- Check if Pro is installed and activated

#### CSS not updating
- Clear Elementor cache: Elementor → Tools → Regenerate CSS
- Clear browser cache

---

## API Reference

For complete API documentation, see the source code in:
- `/includes/skills/class-skill-elementor-advanced.php`

Each tool includes detailed input schema validation.
