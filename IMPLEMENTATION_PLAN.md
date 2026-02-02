# Figma to WordPress Automation Workflow - Agency Scale

## Executive Summary

**Goal**: Build a production-grade pipeline for converting Figma designs to WordPress sites at scale (10+ sites/year) with complex dynamic content.

**Approach**: Design system-first architecture with reusable component library, leveraging Figma MCP for design token extraction and WP-CLI for deployment automation.

**Automation Potential**:
- **Design Tokens**: 90% automated (colors, typography, spacing extraction)
- **Layout Scaffolding**: 60-70% automated (structure, semantic HTML, responsive framework)
- **Custom Components**: 40-50% automated (initial code generation, requires refinement)
- **Deployment**: 80-90% automated (site provisioning, theme installation, block registration)
- **Business Logic**: 10-20% automated (API integrations, custom post types, dynamic queries require manual development)

**Reality Check**: Current AI tools achieve 64-72% visual accuracy and require developer refinement for production use. This workflow treats AI as an accelerator, not a replacement - expect 50-70% time savings for teams with mature design systems.

---

## Phase 1: Foundation Setup (One-Time Investment)

### 1.1 Install Figma MCP Server

**Purpose**: Connects Figma to Claude Code for design context extraction and code generation.

**Installation Steps**:

```bash
# Install Figma MCP server
claude mcp add figma

# Or manually configure in MCP settings
# Add to ~/.claude/mcp.json:
{
  "mcpServers": {
    "figma": {
      "command": "npx",
      "args": ["-y", "@figma/mcp-server-figma"]
    }
  }
}
```

**Obtain Figma API Token**:
1. Go to Figma → Settings → Account
2. Generate Personal Access Token
3. Store securely (required for MCP authentication)

**What This Enables**:
- Extract design tokens (colors, typography, spacing) from Figma files
- Analyze component structure and hierarchy
- Generate code scaffolding with design context
- Export assets (SVGs, PNGs) programmatically

### 1.2 Create WordPress Base Theme (Design System Foundation)

**Create Block Theme Structure**:

```bash
# Create theme directory
mkdir -p ~/wp-themes/juris-base-theme

# Required structure:
juris-base-theme/
├── theme.json          # Design system tokens
├── style.css           # Theme header
├── functions.php       # Theme setup
├── templates/          # Block templates
│   ├── index.html
│   ├── single.html
│   └── page.html
├── parts/              # Reusable template parts
│   ├── header.html
│   └── footer.html
└── patterns/           # Block patterns
```

**Critical File: theme.json**

This is where Figma design tokens get translated to WordPress. Based on Juris Digital branding:

```json
{
  "version": 2,
  "settings": {
    "color": {
      "palette": [
        {"name": "Black", "slug": "jd-black", "color": "#222222"},
        {"name": "Blue", "slug": "jd-blue", "color": "#14EEEE"},
        {"name": "Green", "slug": "jd-green", "color": "#6FFF2C"}
      ],
      "gradients": [
        {
          "name": "JD Gradient",
          "slug": "jd-gradient",
          "gradient": "linear-gradient(135deg, #6FFF2C, #14EEEE)"
        }
      ]
    },
    "typography": {
      "fontFamilies": [
        {
          "name": "Be Vietnam",
          "slug": "be-vietnam",
          "fontFamily": "Be Vietnam, Montserrat, sans-serif"
        },
        {
          "name": "Gotu",
          "slug": "gotu",
          "fontFamily": "Gotu, Montserrat, sans-serif"
        }
      ],
      "fontSizes": [
        {"name": "Small", "slug": "small", "size": "14px"},
        {"name": "Medium", "slug": "medium", "size": "16px"},
        {"name": "Large", "slug": "large", "size": "20px"},
        {"name": "XL", "slug": "xl", "size": "24px"},
        {"name": "XXL", "slug": "xxl", "size": "32px"}
      ]
    },
    "spacing": {
      "units": ["px", "em", "rem", "vh", "vw", "%"],
      "spacingSizes": [
        {"name": "XS", "slug": "xs", "size": "0.5rem"},
        {"name": "S", "slug": "s", "size": "1rem"},
        {"name": "M", "slug": "m", "size": "1.5rem"},
        {"name": "L", "slug": "l", "size": "2rem"},
        {"name": "XL", "slug": "xl", "size": "3rem"}
      ]
    },
    "layout": {
      "contentSize": "1140px",
      "wideSize": "1400px"
    }
  },
  "styles": {
    "typography": {
      "fontFamily": "var(--wp--preset--font-family--be-vietnam)"
    },
    "color": {
      "text": "var(--wp--preset--color--jd-black)"
    }
  }
}
```

**Pro Tip**: Set `SCRIPT_DEBUG` to true in wp-config.php during development to bypass 30+ second theme.json caching.

### 1.3 Set Up Component Library Architecture

**Decision Point: ACF Blocks vs. Gutenberg Blocks**

Given your team's capabilities (PHP/React comfortable), here's the recommendation:

**Use ACF Blocks for**:
- Content-heavy components (testimonials, case studies, team members)
- Client-editable sections (CTAs, feature grids)
- Rapid development needs
- Components with complex field groups

**Use Native Gutenberg Blocks for**:
- Interactive components (calculators, filters, search)
- Performance-critical elements
- Components needing advanced JavaScript
- Long-term maintainability without plugin dependencies

**Hybrid Approach** (Recommended):
- **Core layout blocks**: Native Gutenberg (hero, section wrappers, grid)
- **Content blocks**: ACF blocks (testimonial, case study, team member)
- **Interactive elements**: Native Gutenberg (search, filters, forms)

**ACF Pro Setup**:

```bash
# Install ACF Pro (requires license)
# Add to composer.json:
{
  "repositories": [
    {
      "type": "composer",
      "url": "https://connect.advancedcustomfields.com"
    }
  ],
  "require": {
    "wpengine/advanced-custom-fields-pro": "*"
  }
}
```

**Create Block Registration System**:

```php
// functions.php
function juris_register_blocks() {
    // Register ACF block types
    if (function_exists('acf_register_block_type')) {
        acf_register_block_type([
            'name' => 'testimonial',
            'title' => 'Testimonial',
            'description' => 'Client testimonial block',
            'render_template' => 'blocks/testimonial.php',
            'category' => 'juris-blocks',
            'icon' => 'format-quote',
            'keywords' => ['testimonial', 'quote', 'review'],
            'supports' => [
                'anchor' => true,
                'align' => ['wide', 'full'],
            ],
        ]);
    }
}
add_action('acf/init', 'juris_register_blocks');
```

### 1.4 Install WordPress Automation Tools

**WP-CLI Installation** (if not already installed):

```bash
# macOS/Linux
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp

# Test installation
wp --info
```

**Create Site Provisioning Script**:

```bash
#!/bin/bash
# provision-site.sh - Automates new client site setup

SITE_NAME=$1
DOMAIN=$2

# Create WordPress installation
wp core download --path=/var/www/$SITE_NAME

# Configure wp-config.php
wp config create \
  --dbname="${SITE_NAME}_db" \
  --dbuser=root \
  --dbpass=password \
  --path=/var/www/$SITE_NAME

# Install WordPress
wp core install \
  --url="$DOMAIN" \
  --title="$SITE_NAME" \
  --admin_user=admin \
  --admin_email=admin@$DOMAIN

# Install base theme
wp theme install /path/to/juris-base-theme --activate

# Install required plugins
wp plugin install advanced-custom-fields-pro --activate
wp plugin install wordpress-seo --activate

# Import block patterns
wp import block-patterns.xml

echo "Site provisioned at $DOMAIN"
```

---

## Phase 2: Design-to-Code Workflow

### 2.1 Figma Design System Setup

**Figma File Organization** (Critical for Automation):

1. **Create Design System File**:
   - Name: "Juris Design System - Master"
   - Structure:
     - Page 1: Design Tokens (colors, typography, spacing)
     - Page 2: Components (buttons, cards, forms)
     - Page 3: Patterns (hero sections, feature grids, CTAs)
     - Page 4: Templates (full page layouts)

2. **Use Figma Variables** (2026 Best Practice):
   - Colors: Create color variables for all brand colors
   - Typography: Font family, size, weight, line height variables
   - Spacing: Spacing scale variables (4px, 8px, 16px, 24px, 32px, 48px, 64px)
   - Breakpoints: Responsive breakpoint variables

   **Example Variable Setup**:
   ```
   Collections:
   - Colors
     - Primary/Black: #222222
     - Accent/Blue: #14EEEE
     - Accent/Green: #6FFF2C
   - Spacing
     - xs: 8px
     - sm: 16px
     - md: 24px
     - lg: 32px
     - xl: 48px
   - Typography
     - font-family-primary: "Be Vietnam"
     - font-family-secondary: "Gotu"
   ```

3. **Component Naming Convention**:
   - Use forward slashes for hierarchy: `Button/Primary`, `Card/Testimonial`
   - Match WordPress block names: `testimonial`, `case-study`, `cta-block`
   - Add variants: `Button/Primary/Default`, `Button/Primary/Hover`

4. **Auto Layout** (Essential for Responsive):
   - Use Auto Layout for all components
   - Set responsive constraints (hug, fill, fixed)
   - Define padding and spacing with variables

### 2.2 Design Token Extraction (Automated)

**Method 1: Figma MCP + Claude Code**

Use Claude Code to extract design tokens directly from Figma:

```
Prompt to Claude Code:
"Using the Figma MCP server, extract all design tokens from [Figma File URL]:
- Color palette
- Typography scale (font families, sizes, weights)
- Spacing scale
- Border radii
- Shadows

Output as theme.json format for WordPress."
```

Claude will:
1. Connect to Figma via MCP
2. Read Figma Variables
3. Generate theme.json structure
4. Apply Juris Digital naming conventions

**Method 2: Manual Export (Fallback)**

If MCP unavailable, use Figma Tokens plugin:
1. Install "Figma Tokens" plugin
2. Export as JSON
3. Transform to theme.json using custom script

### 2.3 Component Code Generation (Semi-Automated)

**Workflow for Each Component**:

1. **Screenshot Component in Figma**
   - Select component frame
   - Export as PNG (2x for clarity)

2. **Use screenshot-to-code**

   Option A: Use Claude Code with screenshot:
   ```
   Prompt to Claude:
   "Convert this screenshot to a WordPress ACF block.
   Requirements:
   - Use ACF fields for editable content
   - Follow Juris Digital theme.json tokens
   - Responsive (mobile-first)
   - Accessible (ARIA labels, semantic HTML)

   [Attach screenshot]"
   ```

   Option B: Use open-source screenshot-to-code tool:
   ```bash
   # Run screenshot-to-code with Claude Opus 4.5
   # Generates React or HTML+Tailwind
   # Manually convert to WordPress block
   ```

3. **Refine Generated Code**

   **For ACF Blocks**:
   ```php
   <?php
   // blocks/testimonial.php

   $quote = get_field('quote');
   $author = get_field('author');
   $role = get_field('role');

   ?>
   <div class="testimonial-block" style="background: #f8f8f8; border-left: 6px solid var(--wp--preset--color--jd-blue);">
       <blockquote style="font-size: 20px; font-style: italic; color: var(--wp--preset--color--jd-black);">
           "<?php echo esc_html($quote); ?>"
       </blockquote>
       <footer>
           <strong><?php echo esc_html($author); ?></strong>
           <span><?php echo esc_html($role); ?></span>
       </footer>
   </div>
   ```

   **For Gutenberg Blocks**:
   ```bash
   # Create block using WordPress CLI
   npx @wordpress/create-block@latest hero-section

   # Edit src/edit.js with generated code
   # Edit src/save.js for frontend output
   # Update block.json with attributes
   ```

4. **Register ACF Field Groups**

   ```php
   // In functions.php or separate file
   if (function_exists('acf_add_local_field_group')) {
       acf_add_local_field_group([
           'key' => 'group_testimonial',
           'title' => 'Testimonial Block Fields',
           'fields' => [
               [
                   'key' => 'field_quote',
                   'label' => 'Quote',
                   'name' => 'quote',
                   'type' => 'textarea',
                   'required' => 1,
               ],
               [
                   'key' => 'field_author',
                   'label' => 'Author Name',
                   'name' => 'author',
                   'type' => 'text',
                   'required' => 1,
               ],
               [
                   'key' => 'field_role',
                   'label' => 'Role/Title',
                   'name' => 'role',
                   'type' => 'text',
               ],
           ],
           'location' => [
               [
                   [
                       'param' => 'block',
                       'operator' => '==',
                       'value' => 'acf/testimonial',
                   ],
               ],
           ],
       ]);
   }
   ```

### 2.4 Block Pattern Creation (High Automation)

**Block Patterns** = Reusable page sections built from blocks. These are highly automatable.

**Generate Pattern from Figma**:

1. **Design full section in Figma** (e.g., "Hero Section - Law Firm")
2. **Use Claude Code to convert**:
   ```
   Prompt:
   "Convert this Figma section to a WordPress block pattern.
   Use existing blocks: core/heading, core/paragraph, core/button, core/image
   Output as block pattern registration code."
   ```

3. **Register Pattern**:
   ```php
   // patterns/hero-law-firm.php
   <?php
   /**
    * Title: Hero Section - Law Firm
    * Slug: juris/hero-law-firm
    * Categories: featured
    */
   ?>

   <!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"jd-black","layout":{"type":"constrained"}} -->
   <div class="wp-block-group alignfull has-jd-black-background-color has-background">
       <!-- wp:heading {"level":1,"textColor":"white","fontSize":"xxl"} -->
       <h1 class="has-white-color has-text-color has-xxl-font-size">Experienced Legal Representation</h1>
       <!-- /wp:heading -->

       <!-- wp:paragraph {"textColor":"white"} -->
       <p class="has-white-color has-text-color">Serving clients across Colorado with over 20 years of expertise.</p>
       <!-- /wp:paragraph -->

       <!-- wp:button {"backgroundColor":"jd-blue","textColor":"jd-black"} -->
       <div class="wp-block-button"><a class="wp-block-button__link has-jd-black-color has-jd-blue-background-color has-text-color has-background">Get Free Consultation</a></div>
       <!-- /wp:button -->
   </div>
   <!-- /wp:group -->
   ```

**Automation Advantage**: Block patterns can be created 80-90% via AI, minimal refinement needed.

---

## Phase 3: Production Workflow (Per Client Site)

### 3.1 Client Design Review

**Before Any Code**:

1. Client provides Figma design or design brief
2. Review against Juris design system
3. Identify:
   - Reusable patterns (can use existing)
   - New components (need development)
   - Custom functionality (API integrations, CPTs)

**Use Component Mapping**:
- Map Figma components to existing WordPress blocks
- Document new blocks needed
- Estimate development effort (# of new blocks × average time)

### 3.2 Automated Site Provisioning

**Run WP-CLI Provisioning Script**:

```bash
# Create new client site
./provision-site.sh "Smith Law Firm" "smithlawfirm.com"

# Script automatically:
# - Installs WordPress
# - Activates Juris base theme
# - Installs required plugins (ACF Pro, Yoast SEO)
# - Registers custom blocks
# - Imports block patterns
# - Sets up theme.json with Juris branding
```

**Result**: Fresh WordPress install ready for content in 5-10 minutes (90% automated).

### 3.3 Content Population

**Option A: Manual Block Editor**
- Client/team adds content using block patterns
- Drag-and-drop from pattern library
- Customize with ACF fields

**Option B: Programmatic via REST API**

```bash
# Create page with hero pattern
wp post create \
  --post_type=page \
  --post_title="Home" \
  --post_content="$(cat hero-pattern.html)" \
  --post_status=publish
```

**Option C: AI Content Generation**

Use WordPress AI plugins (Elementor AI, Divi AI) OR integrate with Claude Code:

```
Prompt to Claude:
"Generate WordPress block content for Smith Law Firm homepage.
Practice areas: Personal Injury, Criminal Defense, Family Law
Location: Denver, Colorado
Include: Hero, Practice Areas grid, Testimonial, CTA
Use Juris block patterns."
```

### 3.4 Custom Component Development (As Needed)

**For new components not in library**:

1. **Extract design from Figma** (screenshot or MCP)
2. **Generate code with Claude Code**
3. **Create ACF block or Gutenberg block**
4. **Add to component library** for reuse
5. **Document in pattern library**

**Development Time** (with AI assistance):
- Simple ACF block (testimonial, card): 1-2 hours (50% faster than manual)
- Complex Gutenberg block (interactive filter): 4-6 hours (40% faster)
- Custom post type + archive: 3-4 hours (30% faster)

### 3.5 Dynamic Content Integration

**For Complex Applications** (directories, case studies, custom databases):

**Custom Post Types**:

```php
// Register custom post type
function juris_register_case_studies() {
    register_post_type('case_study', [
        'labels' => [
            'name' => 'Case Studies',
            'singular_name' => 'Case Study',
        ],
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true, // Gutenberg support
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'rewrite' => ['slug' => 'case-studies'],
    ]);
}
add_action('init', 'juris_register_case_studies');
```

**ACF Field Groups for CPT**:
- Practice Area (taxonomy)
- Client Name
- Case Result
- Settlement Amount
- Testimonial

**Archive Template** (using blocks):
```html
<!-- wp:query {"queryId":1,"query":{"postType":"case_study","perPage":12}} -->
<div class="wp-block-query">
    <!-- wp:post-template -->
        <!-- wp:post-featured-image /-->
        <!-- wp:post-title /-->
        <!-- wp:post-excerpt /-->
    <!-- /wp:post-template -->

    <!-- wp:query-pagination -->
    <!-- /wp:query-pagination -->
</div>
<!-- /wp:query -->
```

**Automation Level**: 20-30% - Requires manual schema design, field configuration, custom queries.

---

## Phase 4: Deployment & Testing

### 4.1 Automated Testing

**Visual Regression Testing**:

```bash
# Install BackstopJS for screenshot comparison
npm install -g backstopjs

# Create reference screenshots from Figma
# Compare WordPress output to Figma designs
backstop test --config=backstop.config.js
```

**Accessibility Testing**:

```bash
# Install Pa11y
npm install -g pa11y

# Test all pages
pa11y-ci sitemap.xml
```

**Performance Testing**:

```bash
# Lighthouse CI
npm install -g @lhci/cli

lhci autorun --collect.url=https://clientsite.com
```

### 4.2 Deployment Automation

**WP-CLI Deployment Script**:

```bash
#!/bin/bash
# deploy.sh - Push to production

SITE_URL=$1

# Export database from staging
wp db export staging-backup.sql --path=/var/www/staging

# Import to production
wp db import staging-backup.sql --path=/var/www/production

# Search-replace URLs
wp search-replace 'staging.client.com' "$SITE_URL" --path=/var/www/production

# Clear caches
wp cache flush --path=/var/www/production

# Regenerate thumbnails
wp media regenerate --yes --path=/var/www/production

echo "Deployed to $SITE_URL"
```

**Result**: 80-90% automated deployment process.

---

## Automation Summary by Component

| Task | Manual Time | With Automation | Savings | Automation % |
|------|-------------|-----------------|---------|--------------|
| Design token extraction | 2-3 hours | 15-30 min | 85% | 90% |
| Theme.json setup | 1-2 hours | 15-30 min | 75% | 85% |
| Simple component (testimonial) | 2-3 hours | 1 hour | 60% | 60% |
| Complex component (filter) | 8-10 hours | 4-5 hours | 50% | 50% |
| Block pattern creation | 1 hour | 15 min | 75% | 80% |
| Site provisioning | 2-3 hours | 10 min | 95% | 95% |
| Custom post type setup | 3-4 hours | 2-3 hours | 25% | 30% |
| Content population | 4-6 hours | 2-3 hours | 50% | 50% |
| Testing & QA | 4-6 hours | 2-3 hours | 50% | 50% |
| Deployment | 2 hours | 15 min | 87% | 90% |

**Overall**: 50-70% time savings for complete site builds with mature design system.

---

## Recommended Tool Stack

### Essential (Required)
- **Figma MCP Server**: Design context extraction - FREE
- **Claude Code**: Code generation, design-to-code conversion - FREE (with Claude subscription)
- **WP-CLI**: Site provisioning automation - FREE
- **ACF Pro**: Rapid block development - $249/year (Freelancer) or $849/year (Agency Bundle for unlimited sites)

### Recommended (High ROI)
- **screenshot-to-code** (open source): Initial component scaffolding - FREE
- **Builder.io**: Component mapping for design systems - $40/month Pro plan
- **BackstopJS**: Visual regression testing - FREE
- **Figma Tokens** plugin: Design token export - FREE

### Optional (Nice to Have)
- **Locofy.ai**: Advanced component generation - $40/month Pro
- **UiChemy**: Quick Figma-to-Gutenberg conversion - Free tier available, $19-49/month for full features
- **Pa11y**: Accessibility testing - FREE
- **Lighthouse CI**: Performance monitoring - FREE

### Don't Need (Based on Your Skills)
- Page builders (Elementor Pro, Divi) - you can build custom blocks
- Simple AI WordPress builders (10Web, ZipWP) - too limiting for complex sites

**Estimated Monthly Cost**: $100-200/month for essential tools + ACF Pro annual cost.

---

## Implementation Roadmap

### Week 1: Foundation
- [ ] Install Figma MCP server
- [ ] Create Juris base theme with theme.json
- [ ] Set up WP-CLI provisioning script
- [ ] Install ACF Pro and create block registration system

### Week 2-3: Component Library (Build Once)
- [ ] Audit Figma designs for common components
- [ ] Build 10-15 core ACF blocks (testimonial, CTA, card, hero, etc.)
- [ ] Create 20-30 block patterns for common sections
- [ ] Document component library

### Week 4: First Client Site (Pilot)
- [ ] Run automated provisioning
- [ ] Test AI-assisted component generation
- [ ] Build 2-3 custom blocks for unique needs
- [ ] Deploy and measure time savings

### Ongoing: Refinement
- [ ] Add new components to library as needed
- [ ] Improve AI prompts based on results
- [ ] Expand block pattern library
- [ ] Scale to additional client sites

**Timeline**: 4 weeks to production-ready system, then 50-70% faster site builds going forward.

---

## Critical Success Factors

### Must Have
1. **Mature Figma design system** with variables and consistent naming
2. **Design-development collaboration** - designers structure Figma for automation
3. **Component library discipline** - resist custom one-off components, always consider reusability
4. **Code review process** - all AI-generated code gets reviewed before production
5. **Client education** - set expectations that AI accelerates, doesn't eliminate, development time

### Common Pitfalls to Avoid
1. **Expecting pixel-perfect AI output** - budget 30-50% time for refinement
2. **Skipping design system setup** - without Figma variables and theme.json, automation gains are minimal
3. **Building every component custom** - leverage block patterns and existing blocks first
4. **No testing infrastructure** - AI code still needs automated tests
5. **Ignoring accessibility** - AI doesn't automatically create WCAG-compliant code

### Metrics to Track
- Time to build new component (before/after AI)
- Time to provision new site (before/after automation)
- Number of reusable components in library
- Percentage of sites using standard patterns vs. custom development
- Client satisfaction with design consistency

---

## What You CAN Automate (High Confidence)

✅ **Design token extraction** - Figma variables → theme.json (90% automated)
✅ **Site provisioning** - New WordPress install with theme, plugins, blocks (95% automated)
✅ **Block pattern creation** - Reusable layouts from Figma sections (80% automated)
✅ **Simple component scaffolding** - Testimonials, cards, CTAs (60% automated)
✅ **Deployment** - Staging to production with WP-CLI (90% automated)
✅ **Content population** - Using AI for initial drafts (50% automated)

## What You CAN'T Fully Automate (Manual Work Required)

❌ **Custom business logic** - API integrations, custom queries (10-20% automated)
❌ **Complex interactions** - Filters, search, dynamic forms (30-40% automated)
❌ **Accessibility compliance** - ARIA labels, keyboard nav, screen reader testing (20% automated)
❌ **Performance optimization** - Lazy loading, critical CSS, image optimization (30% automated)
❌ **Quality assurance** - Cross-browser testing, edge cases, user testing (30% automated)
❌ **Client-specific customizations** - Unique features not in component library (40% automated)

## The Reality

This workflow won't eliminate developers - it makes good developers 2-3x faster by handling repetitive tasks (token extraction, scaffolding, provisioning) so they focus on complex problems (business logic, integrations, optimization).

**Expected outcome**: Build a 10-page complex WordPress site in 2-3 weeks instead of 4-6 weeks. First few sites take longer as you build the component library, then acceleration compounds with each new site.

---

## Next Steps

1. **Answer tool budget question** - Confirm ACF Pro, Builder.io, or other paid tools
2. **Audit Figma files** - Review existing designs for component patterns
3. **Pilot site selection** - Choose first client site to test workflow
4. **Begin foundation setup** - Install MCP, create base theme, set up WP-CLI

Ready to implement this workflow?
