# Figma Setup Guide

How to structure your Figma design files for optimal automation with the Figma-to-WordPress workflow.

## Design System Organization

### Create Master Design System File

**File Name:** "Juris Design System - Master"

**Page Structure:**
1. **Design Tokens** - Colors, typography, spacing variables
2. **Components** - Buttons, cards, forms, UI elements
3. **Patterns** - Hero sections, feature grids, CTAs, full page sections
4. **Templates** - Complete page layouts

## Figma Variables Setup (Critical for Automation)

### Color Variables

Create a "Colors" collection with these variables:

```
Colors Collection:
├── Primary/Black: #222222
├── Accent/Blue: #14EEEE
├── Accent/Green: #6FFF2C
├── Neutral/White: #FFFFFF
└── Neutral/Light Gray: #F8F8F8
```

**How to create:**
1. Open Figma → Right panel → Variables tab
2. Click "+" → Create collection → Name: "Colors"
3. Add each color variable with name and hex value
4. Apply to all text, fills, strokes in your designs

### Typography Variables

Create a "Typography" collection:

```
Typography Collection:
├── font-family-primary: "Be Vietnam Pro"
├── font-family-secondary: "Gotu"
├── font-size-small: 14
├── font-size-medium: 16
├── font-size-large: 20
├── font-size-xl: 24
├── font-size-xxl: 32
└── font-size-huge: 40
```

**Important:** Use decimal numbers (not strings) for font sizes

### Spacing Variables

Create a "Spacing" collection:

```
Spacing Collection:
├── xs: 8
├── sm: 16
├── md: 24
├── lg: 32
├── xl: 48
└── xxl: 64
```

## Component Naming Conventions

### Use Forward Slashes for Hierarchy

**Good:**
- `Button/Primary`
- `Button/Secondary`
- `Card/Testimonial`
- `Card/Feature`
- `Hero/Default`
- `Hero/WithImage`

**Bad:**
- `Primary Button` (no hierarchy)
- `testimonial-card` (inconsistent separator)

### Match WordPress Block Names

Name components to match WordPress blocks you'll create:

**Figma Component** → **WordPress Block**
- `Testimonial` → `acf/testimonial`
- `CTA Block` → `acf/cta`
- `Feature Grid` → `acf/feature-grid`

### Add Variants for States

```
Button/Primary/
├── Default
├── Hover
└── Disabled
```

## Auto Layout (Essential for Responsive Design)

### Enable Auto Layout on All Components

1. Select frame → Right panel → Auto Layout (Shift + A)
2. Set direction (horizontal/vertical)
3. Define padding with spacing variables
4. Set item spacing with variables

### Responsive Constraints

Set how elements resize:

- **Hug contents** - Size adapts to content (buttons, tags)
- **Fill container** - Expands to fill parent (hero sections)
- **Fixed** - Doesn't resize (icons, avatars)

### Example: Responsive Card

```
Card Frame (Auto Layout - Vertical)
├── Padding: var(--spacing-md) on all sides
├── Gap between items: var(--spacing-sm)
├── Width: Fill container
└── Height: Hug contents

Content structure:
├── Image (Fixed height: 200px, Width: Fill)
├── Heading (Hug contents)
├── Description (Hug contents)
└── Button (Hug contents, Align: center)
```

## Frame Structure Best Practices

### Semantic Naming

Name frames clearly for code generation:

**Good:**
- `Hero Section`
- `Features Grid`
- `Testimonial Card`
- `CTA Banner`

**Bad:**
- `Frame 1234`
- `Rectangle 45`
- `Group 7`

### Layer Organization

Keep layer panel clean:

```
Page: Homepage
├── Section: Hero
│   ├── Content (Auto Layout)
│   │   ├── Heading
│   │   ├── Subheading
│   │   └── CTA Button
│   └── Image
├── Section: Features
│   └── Feature Grid (Auto Layout)
│       ├── Feature 1
│       ├── Feature 2
│       └── Feature 3
└── Section: Testimonials
```

## Preparing for Export

### Before AI Extraction

1. **Apply variables everywhere** - Replace hard-coded colors/spacing with variables
2. **Name all frames** - Remove default "Frame 1" names
3. **Use components** - Convert repeating elements to components
4. **Set Auto Layout** - Enable on all containers
5. **Organize layers** - Group related elements logically

### Component Library Checklist

Ensure you have these common components:

- [ ] Primary Button
- [ ] Secondary Button
- [ ] Text Link
- [ ] Heading styles (H1-H4)
- [ ] Paragraph text
- [ ] Card container
- [ ] Form input
- [ ] Icon set
- [ ] Logo

### Pattern Library Checklist

Create reusable section patterns:

- [ ] Hero section (with variations)
- [ ] Feature grid (3-column)
- [ ] Testimonial block
- [ ] CTA banner
- [ ] Footer
- [ ] Header/Navigation

## Annotation for Developers

### Component Documentation

Add descriptions to components:

1. Right-click component → Add description
2. Document:
   - Purpose (e.g., "Primary CTA button for homepage")
   - When to use (e.g., "Use for main conversion actions")
   - WordPress block name (e.g., "Maps to acf/cta-button")

### Dev Mode Preparation

Enable Dev Mode features:

1. Open Dev Mode (top-right toggle)
2. Set measurement units to pixels
3. Pin important distances for developers
4. Add code snippets if custom CSS needed

## Exporting Assets

### Icon Export

1. Select icon/SVG
2. Export settings: SVG, include "id" attribute
3. Group related icons in "Icons" page
4. Name clearly: `icon-check`, `icon-arrow`, etc.

### Image Export

1. Mark for export: Select frame → Export section → "+"
2. Settings:
   - Format: PNG or WebP
   - Scale: 2x for retina
   - Suffix: @2x
3. Organize in "Assets" page

## Figma Plugin Recommendations

### For Token Management

- **Figma Tokens** - Export design tokens as JSON
- **Style Dictionary** - Transform tokens to multiple formats

### For Development Handoff

- **Figma Inspect** - Share designs with developers
- **Zeplin** - Design-to-code collaboration (if needed)

## Checklist Before Automation

Before running Figma MCP extraction:

- [ ] All colors use variables (no hard-coded hex values)
- [ ] Typography uses text styles and variables
- [ ] Spacing uses spacing variables
- [ ] All frames have semantic names
- [ ] Components are properly named with hierarchy
- [ ] Auto Layout enabled on containers
- [ ] Variants created for component states
- [ ] Layers organized logically
- [ ] Assets marked for export
- [ ] Documentation added to components

## Figma File URL Format

When providing Figma URLs to Claude Code for token extraction:

**Format:** `https://www.figma.com/file/[FILE_ID]/[FILE_NAME]`

**Example:**
```
https://www.figma.com/file/abc123def456/Juris-Design-System
```

**To get your file URL:**
1. Open Figma file
2. Click "Share" button (top-right)
3. Copy link
4. Ensure "Anyone with the link can view" is enabled

## Common Mistakes to Avoid

### ❌ Hard-coded values instead of variables
**Problem:** Colors/spacing won't extract to theme.json
**Solution:** Create variables and apply them

### ❌ Unnamed frames and components
**Problem:** AI can't generate semantic code
**Solution:** Name everything clearly

### ❌ No Auto Layout
**Problem:** Won't translate to responsive CSS
**Solution:** Apply Auto Layout to all containers

### ❌ Inconsistent naming
**Problem:** Components won't map to WordPress blocks
**Solution:** Use forward-slash hierarchy consistently

### ❌ Too many one-off designs
**Problem:** Can't build reusable component library
**Solution:** Identify patterns, create components

## Next Steps

After setting up your Figma file:

1. Run Figma MCP token extraction (see main README)
2. Generate theme.json from variables
3. Export component screenshots for AI conversion
4. Build WordPress blocks from components

For detailed implementation steps, see [IMPLEMENTATION_PLAN.md](../IMPLEMENTATION_PLAN.md)
