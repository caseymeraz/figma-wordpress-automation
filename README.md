# Figma to WordPress Automation Workflow

**Agency-scale automation for converting Figma designs to production WordPress sites**

This repository contains the complete implementation guide, scripts, and starter files for automating Figma-to-WordPress conversion at scale. Designed for agencies building 10+ WordPress sites per year with complex dynamic content.

## 📊 Expected Results

- **50-70% time savings** on complete site builds
- **90% automation** for design token extraction and site provisioning
- **2-3 weeks** to build 10-page complex site (vs. 4-6 weeks traditional)
- **4 weeks** initial setup, then compounding acceleration on every subsequent site

## 📁 Repository Contents

```
figma-wordpress-automation/
├── README.md                          # This file
├── IMPLEMENTATION_PLAN.md             # Detailed step-by-step plan
├── Figma-WordPress-Automation-Strategy.pdf  # Executive memo
├── wordpress-theme/                   # Base WordPress theme with Juris Digital branding
│   ├── theme.json                     # Design system tokens
│   ├── style.css                      # Theme header
│   ├── functions.php                  # Theme setup & block registration
│   ├── templates/                     # Block templates
│   ├── parts/                         # Template parts (header, footer)
│   └── patterns/                      # Block patterns
├── acf-blocks/                        # Example ACF block templates
│   ├── testimonial/                   # Testimonial block example
│   ├── cta/                           # CTA block example
│   └── feature-grid/                  # Feature grid block example
├── scripts/                           # Automation scripts
│   ├── provision-site.sh              # WP-CLI site provisioning
│   ├── deploy.sh                      # Deployment automation
│   └── extract-tokens.js              # Figma token extraction helper
└── docs/                              # Additional documentation
    ├── figma-setup-guide.md           # How to structure Figma files
    ├── block-development.md           # Block development guidelines
    └── troubleshooting.md             # Common issues and solutions
```

## 🚀 Quick Start

### Prerequisites

- **Node.js** 18+ and npm
- **WordPress** 6.4+ installation
- **WP-CLI** installed ([installation guide](https://wp-cli.org/))
- **Figma** account with design files
- **Claude Code** or AI coding assistant
- **ACF Pro** license (Agency Bundle recommended: $849/year)

### Step 1: Install Figma MCP Server

```bash
# Install Figma MCP server
claude mcp add figma

# Or manually add to ~/.claude/mcp.json:
{
  "mcpServers": {
    "figma": {
      "command": "npx",
      "args": ["-y", "@figma/mcp-server-figma"]
    }
  }
}
```

**Get Figma API Token:**
1. Go to Figma → Settings → Account
2. Generate Personal Access Token
3. Store securely for MCP authentication

### Step 2: Set Up Base WordPress Theme

```bash
# Copy base theme to WordPress themes directory
cp -r wordpress-theme /path/to/wordpress/wp-content/themes/juris-base-theme

# OR create symlink for development
ln -s /path/to/figma-wordpress-automation/wordpress-theme /path/to/wordpress/wp-content/themes/juris-base-theme
```

### Step 3: Install ACF Pro

```bash
# Install via Composer (requires ACF Pro license)
composer require wpengine/advanced-custom-fields-pro

# OR install manually via WordPress admin:
# 1. Download ACF Pro from advancedcustomfields.com
# 2. Upload via Plugins → Add New → Upload Plugin
# 3. Activate plugin
```

### Step 4: Run Site Provisioning Script

```bash
# Make script executable
chmod +x scripts/provision-site.sh

# Create new client site
./scripts/provision-site.sh "Client Name" "clientdomain.com"

# This automatically:
# - Installs WordPress
# - Activates base theme
# - Installs required plugins
# - Registers custom blocks
# - Imports block patterns
```

### Step 5: Configure Figma Design System

See `docs/figma-setup-guide.md` for detailed instructions on:
- Setting up Figma Variables for design tokens
- Component naming conventions
- Using Auto Layout for responsive designs
- Preparing files for automated extraction

## 📖 Documentation

### Core Guides

- **[Implementation Plan](IMPLEMENTATION_PLAN.md)** - Complete step-by-step implementation guide with code examples
- **[Figma Setup Guide](docs/figma-setup-guide.md)** - How to structure Figma files for automation
- **[Block Development](docs/block-development.md)** - Creating custom ACF and Gutenberg blocks
- **[Troubleshooting](docs/troubleshooting.md)** - Common issues and solutions

### Executive Summary

See **[Figma-WordPress-Automation-Strategy.pdf](Figma-WordPress-Automation-Strategy.pdf)** for business case, ROI analysis, and strategic overview.

## 🛠️ Tool Stack

### Essential (Required)

| Tool | Cost | Purpose |
|------|------|---------|
| **Figma MCP Server** | FREE | Design context extraction |
| **Claude Code** | FREE* | AI-assisted code generation |
| **WP-CLI** | FREE | Site provisioning automation |
| **ACF Pro** | $849/year | Rapid block development |

*Requires Claude subscription

### Recommended (High ROI)

| Tool | Cost | Purpose |
|------|------|---------|
| **screenshot-to-code** | FREE | Component scaffolding |
| **Builder.io** | $40/month | Component mapping |
| **BackstopJS** | FREE | Visual regression testing |

**Total Monthly Investment:** $100-200/month

## 🎯 Workflow Overview

### Phase 1: Foundation (Week 1)
1. Install Figma MCP server
2. Create base WordPress theme with theme.json
3. Set up WP-CLI provisioning scripts
4. Install and configure ACF Pro

### Phase 2: Component Library (Week 2-3)
1. Audit Figma designs for common components
2. Build 10-15 core ACF blocks
3. Create 20-30 block patterns
4. Document component library

### Phase 3: Pilot Site (Week 4)
1. Run automated provisioning
2. Test AI-assisted component generation
3. Build custom blocks as needed
4. Deploy and measure results

### Phase 4: Production (Ongoing)
1. Scale to additional client sites
2. Expand component library
3. Refine automation workflows
4. Track time savings metrics

## 📈 Automation Breakdown

| Task | Manual Time | Automated Time | Savings | Automation % |
|------|-------------|----------------|---------|--------------|
| Design token extraction | 2-3 hours | 15-30 min | 85% | 90% |
| Site provisioning | 2-3 hours | 10 min | 95% | 95% |
| Block pattern creation | 1 hour | 15 min | 75% | 80% |
| Simple components | 2-3 hours | 1 hour | 60% | 60% |
| Complex components | 8-10 hours | 4-5 hours | 50% | 50% |
| Deployment | 2 hours | 15 min | 87% | 90% |

## ✅ What You CAN Automate

- ✅ Design token extraction (Figma variables → theme.json) - **90% automated**
- ✅ Site provisioning (new WordPress install with theme/plugins/blocks) - **95% automated**
- ✅ Block pattern creation (reusable layouts from Figma) - **80% automated**
- ✅ Simple component scaffolding (testimonials, CTAs, cards) - **60% automated**
- ✅ Deployment (staging to production via WP-CLI) - **90% automated**

## ❌ What Requires Manual Work

- ❌ Custom business logic (API integrations, custom queries) - **10-20% automated**
- ❌ Complex interactions (filters, search, dynamic forms) - **30-40% automated**
- ❌ Accessibility compliance (ARIA, keyboard nav) - **20% automated**
- ❌ Performance optimization (lazy loading, critical CSS) - **30% automated**
- ❌ Client-specific customizations (unique features) - **40% automated**

## 🏗️ Architecture

### Design System First

The workflow is built on a **design system-first** approach:

1. **Design Tokens** (Figma Variables) → **theme.json** (WordPress)
2. **Components** (Figma) → **ACF/Gutenberg Blocks** (WordPress)
3. **Patterns** (Figma Sections) → **Block Patterns** (WordPress)
4. **Templates** (Figma Pages) → **WordPress Templates**

### Hybrid Block Approach

**Use ACF Blocks for:**
- Content-heavy components (testimonials, case studies)
- Client-editable sections
- Rapid development needs

**Use Native Gutenberg Blocks for:**
- Interactive components (calculators, filters)
- Performance-critical elements
- Long-term maintainability

## 🎨 Design System Standards (Juris Digital)

The base theme includes Juris Digital brand tokens:

### Colors
- Black: `#222222` (primary text)
- Blue: `#14EEEE` (accents, highlights)
- Green: `#6FFF2C` (CTAs, emphasis)
- Gradient: `linear-gradient(135deg, #6FFF2C, #14EEEE)`

### Typography
- Primary: Be Vietnam (headings, body)
- Secondary: Gotu (sub-headings)
- Fallback: Montserrat

### Spacing Scale
- XS: 0.5rem (8px)
- S: 1rem (16px)
- M: 1.5rem (24px)
- L: 2rem (32px)
- XL: 3rem (48px)

## 🧪 Testing & Quality Assurance

### Visual Regression Testing

```bash
# Install BackstopJS
npm install -g backstopjs

# Run tests comparing WordPress output to Figma designs
backstop test --config=backstop.config.js
```

### Accessibility Testing

```bash
# Install Pa11y
npm install -g pa11y

# Test all pages
pa11y-ci sitemap.xml
```

### Performance Testing

```bash
# Lighthouse CI
npm install -g @lhci/cli

lhci autorun --collect.url=https://clientsite.com
```

## 📊 Metrics to Track

- Time to build new component (before/after AI)
- Time to provision new site (before/after automation)
- Number of reusable components in library
- Percentage of sites using standard patterns vs. custom development
- Client satisfaction with design consistency

## 🚨 Common Pitfalls to Avoid

1. **Expecting pixel-perfect AI output** - Budget 30-50% time for refinement
2. **Skipping design system setup** - Without Figma variables, automation gains are minimal
3. **Building every component custom** - Leverage block patterns first
4. **No testing infrastructure** - AI code still needs automated tests
5. **Ignoring accessibility** - AI doesn't create WCAG-compliant code automatically

## 💡 Critical Success Factors

1. **Mature Figma design system** with variables and consistent naming
2. **Design-development collaboration** - designers structure Figma for automation
3. **Component library discipline** - resist one-off custom components
4. **Code review process** - all AI-generated code gets reviewed
5. **Client education** - set expectations that AI accelerates, doesn't eliminate development

## 🤝 Contributing

This is an internal Juris Digital repository. For questions or improvements:

1. Submit issues for bugs or feature requests
2. Create pull requests for improvements to scripts or documentation
3. Update examples based on real-world usage

## 📝 License

Internal use only - Juris Digital proprietary workflow.

## 🔗 Additional Resources

- [WordPress Block Editor Handbook](https://developer.wordpress.org/block-editor/)
- [ACF Blocks Documentation](https://www.advancedcustomfields.com/resources/blocks/)
- [Figma MCP Server Guide](https://developers.figma.com/docs/figma-mcp-server/)
- [WP-CLI Commands](https://developer.wordpress.org/cli/commands/)

## 📞 Support

For implementation questions, contact the development team or reference the detailed implementation plan in `IMPLEMENTATION_PLAN.md`.

---

**Last Updated:** February 2, 2026
**Version:** 1.0.0
**Maintained by:** Juris Digital Development Team
