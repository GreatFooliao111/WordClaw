# Elementor Integration Guide

## Overview

WP Agent Core provides deep integration with Elementor page builder, enabling AI-driven creation and modification of pages, sections, containers, and widgets.

## Requirements

- **Elementor Free**: Version 3.6.0 or higher (for Flexbox Containers support)
- **Elementor Pro** (Optional): Version 3.6.0 or higher (for Theme Builder, Forms, Dynamic Tags)
- **WordPress**: 6.0+
- **PHP**: 8.0+

## Features

### 1. Container-Based Layouts (Flexbox & Grid)

The plugin supports modern Elementor container-based layouts:

```json
{
  "type": "container",
  "layout_type": "flexbox",
  "settings": {
    "display": "flex",
    "flex-direction": "row",
    "flex-wrap": "wrap",
    "content-width": "boxed"
  },
  "children": [...]
}
```

Grid layouts are also supported:

```json
{
  "type": "container",
  "layout_type": "grid",
  "settings": {
    "display": "grid",
    "grid-columns-grid": "columns"
  }
}
```

### 2. Available Tools

#### `create_page_structure`
Creates a complete page layout with nested containers and widgets.

**Parameters:**
- `post_id` (int): Target page ID
- `structure` (object): Hierarchical element tree
- `layout_type` (string): 'flexbox', 'grid', or 'section'
- `responsive_settings` (object): Optional device-specific overrides

#### `analyze_page_structure`
Analyzes an existing page and returns a semantic description.

**Returns:**
- Container count and layout types
- Widget inventory with content summaries
- Nested structure visualization

#### `update_widget_content`
Updates specific widget settings without rebuilding the entire page.

**Parameters:**
- `post_id` (int)
- `widget_identifier` (string): Element ID
- `settings` (object): New settings to merge

#### `apply_responsive_style`
Applies device-specific styles (mobile/tablet).

**Parameters:**
- `device`: 'mobile' or 'tablet'
- `styles`: Object with CSS properties

#### `duplicate_section`
Duplicates a container/section within a page.

### 3. Elementor Pro Features (If Available)

When Elementor Pro is detected, additional tools become available:

- `create_theme_template`: Headers, footers, single post templates
- `create_form`: Contact forms with custom fields
- `create_loop_grid`: Custom post/product loops
- `apply_dynamic_tag`: Dynamic content from ACF, post meta, etc.

## Usage Examples

### Creating a Hero Section

Ask the agent:
> "Create a hero section with a heading, subheading, and CTA button centered on the page."

The agent will generate:
```
Container (Flexbox, Column, Centered)
├── Heading: "Welcome to Our Site"
├── Text Editor: "Your compelling subheading here"
└── Button: "Get Started"
```

### Analyzing Existing Pages

Ask:
> "Analyze the structure of page ID 123"

Response:
```
Page contains 5 containers and 12 widgets.
Widget types: heading, text-editor, button, image, icon-box
```

### Responsive Adjustments

Ask:
> "Make the heading font size smaller on mobile devices"

The agent applies:
```json
{
  "title_size_mobile": "small"
}
```

## Security & Permissions

- All operations require `edit_posts` capability
- Elementor must be active (checked via `did_action('elementor/loaded')`)
- Minimum version 3.6.0 enforced for container support
- CSS regeneration triggered after each modification

## Graceful Degradation

If Elementor is not installed:
- The skill reports itself as unavailable
- No fatal errors occur
- Alternative content skills remain functional

If Elementor Pro is missing:
- Pro-specific tools are hidden
- Free features continue working normally

## Troubleshooting

### "Elementor is not active" Error
Ensure Elementor plugin is installed and activated.

### "Version incompatible" Error
Update Elementor to version 3.6.0 or higher for container support.

### Styles Not Updating
The plugin automatically regenerates CSS, but you may need to:
1. Clear browser cache
2. Regenerate files in Elementor → Tools → Regenerate Files

### Widget Not Found
Ensure the widget identifier matches the Element element ID exactly.

## Developer Notes

### Adding Custom Widgets

Extend the `get_default_widget_settings()` method in `class-elementor-skill.php`:

```php
private function get_default_widget_settings( string $type ): array {
    $defaults = [
        // Existing widgets...
        'my-custom-widget' => [
            'setting1' => 'default_value',
        ],
    ];
    return $defaults[ $type ] ?? [];
}
```

### Hooking into Elementor Save

Use WordPress hooks to intercept saves:

```php
add_action( 'elementor/document/save_data', function( $data, $document ) {
    // Log or modify saved data
}, 10, 2 );
```

## Best Practices

1. **Backup First**: Always backup before bulk modifications
2. **Test on Staging**: Verify changes on staging site first
3. **Incremental Changes**: Make small changes rather than full rebuilds
4. **Review Generated Code**: Check Elementor editor after AI modifications

---

*For more information, see the main README.md and API documentation.*
