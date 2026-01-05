# Quick Start Guide - Tailwind WP Theme

## ✅ Theme is Ready to Use!

Your new Tailwind CSS WordPress theme has been created and is ready to activate.

## 📍 Location
```
/Users/macbookpro/Local Sites/ma-mvp/app/public/wp-content/themes/tailwind-wp/
```

## 🚀 Next Steps

### 1. Activate the Theme

Go to your WordPress admin:
- **Appearance → Themes**
- Find "**Tailwind WP**"
- Click "**Activate**"

### 2. Set Up Menus (Optional)

- **Appearance → Menus**
- Create a menu and assign it to "Primary Menu" location

### 3. Start Development Mode

Open Terminal and run:

```bash
cd "/Users/macbookpro/Local Sites/ma-mvp/app/public/wp-content/themes/tailwind-wp"
npm run dev
```

This will watch for changes and auto-rebuild CSS when you edit templates.

---

## 📝 Using Tailwind in Your Templates

### Example 1: Simple Page Template

```php
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-4">
        <?php the_title(); ?>
    </h1>
    <div class="prose prose-slate max-w-none">
        <?php the_content(); ?>
    </div>
</div>
```

### Example 2: Using Component Classes

```php
<div class="card">
    <div class="card-header">
        <h3 class="card-title">My Card</h3>
        <p class="card-description">Card subtitle</p>
    </div>
    <div class="card-content">
        <p>Card body content</p>
    </div>
    <div class="card-footer">
        <button class="btn-primary">Action</button>
    </div>
</div>
```

---

## 🔌 Using Tailwind in Your Plugins

The theme is configured to scan plugin files, so you can use Tailwind classes anywhere:

```php
// In wp-content/plugins/restrict-content/templates/your-template.php
<div class="rounded-lg border border-slate-200 p-6 shadow-sm">
    <h3 class="text-lg font-semibold mb-4">Members Only</h3>
    <p class="text-slate-600 mb-4">Subscribe to access premium content.</p>
    <button class="btn-primary">Subscribe Now</button>
</div>
```

**Important:** After adding new classes to plugin files, Tailwind will automatically detect them on the next build (if `npm run dev` is running).

---

## 🎨 Available Component Classes

### Buttons
- `btn-primary` - Primary button style
- `btn-secondary` - Secondary button style
- `btn-outline` - Outline button style
- `btn-ghost` - Ghost button (no background)
- `btn-link` - Link style button
- `btn-sm` - Small size
- `btn-lg` - Large size

### Cards
- `card` - Card container
- `card-header` - Card header section
- `card-title` - Card title
- `card-description` - Card description text
- `card-content` - Card body content
- `card-footer` - Card footer section

### Forms
- `input` - Text input field (styled with Tailwind Forms plugin)

### Badges
- `badge-default` - Default badge
- `badge-secondary` - Secondary badge
- `badge-outline` - Outline badge

### Alerts
- `alert` - Standard alert
- `alert-destructive` - Error/warning alert

---

## 🎯 Real-World Example

Check out the complete membership form example:

```
/themes/tailwind-wp/examples/plugin-components.php
```

This shows:
- ✅ Pricing cards
- ✅ Registration forms
- ✅ Restricted content messages
- ✅ User dashboards
- ✅ All component styles in action

---

## 🛠️ Build Commands

| Command | Purpose |
|---------|---------|
| `npm run dev` | Development mode (watches for changes) |
| `npm run build` | Production build (minified CSS) |
| `npm run build:editor` | Build editor styles |

---

## 📁 Key Files

| File | Purpose |
|------|---------|
| `src/input.css` | Main Tailwind source (edit here to add custom styles) |
| `assets/css/style.css` | Compiled CSS (auto-generated, don't edit) |
| `tailwind.config.js` | Tailwind configuration (colors, breakpoints, etc.) |
| `functions.php` | Theme setup and WordPress integration |
| `header.php` | Site header with navigation |
| `footer.php` | Site footer |
| `index.php` | Blog/archive template |
| `single.php` | Single post template |
| `page.php` | Page template |

---

## 🎨 Customizing Colors

Edit `src/input.css` to change the color scheme:

```css
:root {
  --primary: 222.2 47.4% 11.2%;  /* Change these values */
  --secondary: 210 40% 96.1%;
  /* etc. */
}
```

Then rebuild:
```bash
npm run build
```

---

## ✨ What Makes This Theme Special?

1. **Pure Tailwind** - No Bootstrap or other frameworks competing
2. **shadcn-Compatible** - Uses the same design tokens and patterns
3. **Plugin-Ready** - Tailwind works in all your custom plugins
4. **Modern Build** - Fast Tailwind CLI (no webpack/gulp complexity)
5. **Production-Ready** - Includes typography, forms, and animation plugins
6. **WordPress Native** - Full WordPress feature support

---

## 🆘 Troubleshooting

### CSS classes not working?

1. Make sure `npm run dev` or `npm run build` has been run
2. Check that the CSS file exists: `assets/css/style.css`
3. Hard refresh your browser (Cmd+Shift+R / Ctrl+Shift+R)

### New plugin classes not showing?

1. Make sure `npm run dev` is running (it watches for changes)
2. Or run `npm run build` manually
3. The theme scans `../plugins/**/*.php` automatically

### Want to modify component styles?

Edit `src/input.css` in the `@layer components` section, then rebuild.

---

## 📚 Resources

- [Tailwind CSS Docs](https://tailwindcss.com/docs)
- [shadcn/ui Components](https://ui.shadcn.com/) (for design inspiration)
- [Tailwind Typography](https://tailwindcss.com/docs/typography-plugin)
- [Tailwind Forms](https://github.com/tailwindlabs/tailwindcss-forms)

---

## 🎉 You're All Set!

Your Tailwind WordPress theme is ready to use. Start building beautiful, modern interfaces with utility-first CSS!

**To begin:**
1. Activate the theme in WordPress admin
2. Run `npm run dev` in the theme directory
3. Start editing templates with Tailwind classes

Happy coding! 🚀
