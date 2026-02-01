# WordPress Plugin Template

This is a template for creating WordPress plugins following modern best practices and PSR-4 standards.

## 🚀 Quick Start

### Step 1: Find & Replace Placeholders

Use your IDE's "Find and Replace in Files" feature to replace the following placeholders throughout the entire plugin directory:

| Placeholder | Description | Example | Replace With |
|-------------|-------------|---------|--------------|
| `{PLUGIN_NAME}` | Your plugin's display name | "My Awesome Plugin" | Your Plugin Name |
| `{Vendor}` | Your vendor/organization namespace | "Acme" | YourCompany |
| `{PluginName}` | Your plugin's namespace component | "CoolFeature" | YourPlugin |
| `{plugin-slug}` | Your plugin's slug for URLs/REST API | "acme-cool-feature" | your-plugin-slug |
| `{plugin-text-domain}` | Your plugin's text domain | "acme-cool-feature" | your-plugin-slug |
| `{plugin_prefix}` | Database table prefix | "acme_cf" | your_prefix |
| `{PLUGIN_PREFIX}` | Constant prefix | "ACME_CF" | YOUR_PREFIX |

**Important**: Make sure to replace in:
- File contents
- File names
- Directory names

### Step 2: Rename Plugin Directory

Rename the plugin directory from `sikada-TEMPLATE` to `{plugin-slug}`.

### Step 3: Rename Main Plugin File

Rename `plugin-template.php` to `{plugin-slug}.php`.

### Step 4: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### Step 5: Build Assets (if using Gutenberg blocks)

```bash
# Development build with watch
npm run dev

# Production build
npm run build
```

### Step 6: Activate Plugin

Activate the plugin in WordPress admin (`Plugins > Installed Plugins`).

---

## 📁 Directory Structure

```
{plugin-slug}/
├── plugin-template.php        # Main plugin file (rename to {plugin-slug}.php)
├── uninstall.php              # Uninstall cleanup script
├── composer.json              # PHP dependencies & autoloading
├── package.json               # JavaScript dependencies & build scripts
├── webpack.config.js          # Asset build configuration
├── .gitignore                 # Git ignore rules
├── README.md                  # This file
├── docs/
│   └── CODING_STANDARDS.md   # Coding standards reference
├── src/                       # PSR-4 autoloaded PHP classes
│   ├── Core/
│   │   └── Plugin.php        # Main plugin initialization
│   ├── Admin/
│   │   └── AdminPage.php     # Example admin page
│   ├── API/
│   │   └── ExampleController.php  # Example REST controller
│   └── Database/
│       └── Schema.php        # Database schema management
├── blocks/                    # Gutenberg blocks (optional)
│   └── example-block/
│       ├── block.json
│       ├── index.js
│       ├── edit.js
│       └── save.js
├── assets/                    # Compiled frontend assets
│   ├── css/
│   └── js/
├── admin/                     # Admin templates & assets
│   ├── css/
│   ├── js/
│   └── views/
└── languages/                 # Translation files
```

---

## 🔧 Customization Guide

### Adding a New REST API Endpoint

1. Create a new controller in `src/API/YourController.php`
2. Extend `WP_REST_Controller`
3. Register in `Plugin.php`:
   ```php
   (new \{Vendor}\{PluginName}\API\YourController())->init();
   ```

### Adding a Custom Post Type

1. Create `src/PostTypes/YourPostType.php`
2. Register on `init` hook
3. Call from `Plugin.php`

### Adding a Gutenberg Block

1. Create `blocks/your-block/` directory
2. Add `block.json`, `index.js`, `edit.js`, `save.js`
3. Register in `Plugin.php`
4. Build with `npm run build`

### Adding Database Tables

1. Edit `src/Database/Schema.php`
2. Add table schema in `create_tables()` method
3. Follow dbDelta formatting rules strictly
4. Deactivate and reactivate plugin to trigger activation hook

---

## 📚 Documentation

See `docs/CODING_STANDARDS.md` for complete coding standards and best practices.

---

## ⚠️ Important Notes

### dbDelta Formatting

When creating database tables, follow these rules **exactly**:
- Two spaces (not tabs) after `PRIMARY KEY`
- Two spaces after `KEY`
- Uppercase SQL keywords
- No trailing spaces

### Security

- Always sanitize input
- Always escape output
- Use nonces for forms
- Check capabilities

### Internationalization

- Use translation functions: `__()`, `_e()`, `_n()`
- Text domain: `{plugin-text-domain}`

---

## 📄 License

GPL v2 or later
