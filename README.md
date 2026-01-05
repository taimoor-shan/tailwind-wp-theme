# Tailwind WP - Modern WordPress Theme

A modern, Tailwind CSS-first WordPress theme optimized for shadcn component libraries and utility-first development.

## Features

- ✨ **Tailwind CSS 3.4+** - Modern utility-first CSS framework
- 🎨 **shadcn-compatible** - Pre-configured with shadcn design tokens and component styles
- 📦 **Component Library Ready** - Includes @tailwindcss/forms, @tailwindcss/typography, and tailwindcss-animate
- 🚀 **Modern Build Tools** - Fast development with Tailwind CLI
- ♿ **Accessible** - Semantic HTML5 markup with ARIA labels
- 📱 **Responsive** - Mobile-first design approach
- 🎯 **Plugin Compatible** - Tailwind classes work in all your custom plugins
- 🔧 **Developer Friendly** - Clean, well-documented code

## Installation

1. **Copy the theme** to your WordPress themes directory:
   ```
   wp-content/themes/tailwind-wp/
   ```

2. **Install dependencies**:
   ```bash
   cd wp-content/themes/tailwind-wp
   npm install
   ```

3. **Build the CSS**:
   ```bash
   npm run build
   ```

4. **Activate the theme** in WordPress Admin → Appearance → Themes

## Development Workflow

### Start Development Mode (with file watching)
```bash
cd /path/to/wp-content/themes/tailwind-wp
npm run dev
```

This will watch for changes in your PHP templates and automatically rebuild the CSS.

### Production Build
```bash
npm run build
```

This creates minified, production-ready CSS files.

### Build Editor Styles
```bash
npm run build:editor
```

## Theme Structure

```
tailwind-wp/
├── assets/
│   ├── css/
│   │   ├── style.css       # Compiled main stylesheet
│   │   └── editor.css      # Compiled editor stylesheet
│   └── js/
│       └── main.js         # Theme JavaScript
├── inc/
│   ├── nav-walker.php      # Tailwind navigation walker
│   ├── template-tags.php   # Custom template tags
│   └── template-functions.php
├── src/
│   ├── input.css           # Main Tailwind input file
│   └── editor.css          # Editor Tailwind input
├── functions.php           # Theme setup and functionality
├── header.php              # Header template
├── footer.php              # Footer template
├── index.php               # Main template
├── single.php              # Single post template
├── page.php                # Page template
├── sidebar.php             # Sidebar template
├── style.css               # Theme metadata
├── tailwind.config.js      # Tailwind configuration
└── package.json            # Node dependencies
```

## Using Tailwind Classes

### In Theme Templates

Simply use Tailwind utility classes in any theme file:

```php
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-slate-900">
        <?php the_title(); ?>
    </h1>
    <div class="prose prose-slate max-w-none">
        <?php the_content(); ?>
    </div>
</div>
```

### In Custom Plugins

The theme's Tailwind configuration includes plugin directories, so your custom plugins can use Tailwind classes:

```php
// In wp-content/plugins/your-plugin/templates/something.php
<div class="rounded-lg border border-slate-200 p-6 shadow-sm">
    <h3 class="text-lg font-semibold mb-4">Plugin Content</h3>
    <p class="text-slate-600">Your content here...</p>
</div>
```

## shadcn-Style Components

The theme includes pre-built component classes compatible with shadcn design patterns:

### Buttons
```php
<button class="btn-primary">Primary Button</button>
<button class="btn-secondary">Secondary Button</button>
<button class="btn-outline">Outline Button</button>
<button class="btn-ghost">Ghost Button</button>

<!-- Size variants -->
<button class="btn-primary btn-sm">Small</button>
<button class="btn-primary btn-lg">Large</button>
```

### Cards
```php
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Card Title</h3>
        <p class="card-description">Card description text</p>
    </div>
    <div class="card-content">
        <p>Card content goes here...</p>
    </div>
    <div class="card-footer">
        <button class="btn-primary">Action</button>
    </div>
</div>
```

### Form Inputs
```php
<input type="text" class="input" placeholder="Enter text..." />
```

### Badges
```php
<span class="badge-default">Default</span>
<span class="badge-secondary">Secondary</span>
<span class="badge-outline">Outline</span>
```

### Alerts
```php
<div class="alert">
    <p>This is a standard alert message.</p>
</div>

<div class="alert alert-destructive">
    <p>This is a destructive/error alert.</p>
</div>
```

## Custom Color System

The theme uses CSS variables for colors (shadcn-compatible):

```css
:root {
  --background: 0 0% 100%;
  --foreground: 222.2 84% 4.9%;
  --primary: 222.2 47.4% 11.2%;
  --secondary: 210 40% 96.1%;
  /* ...more color tokens */
}
```

You can customize these in `src/input.css` to match your brand.

## Customization

### Modify Tailwind Configuration

Edit `tailwind.config.js` to customize:
- Colors
- Spacing
- Breakpoints
- Fonts
- And more

```js
module.exports = {
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#...',
          // ...
        }
      }
    }
  }
}
```

### Add Custom Components

In `src/input.css`, add your own component styles:

```css
@layer components {
  .my-custom-component {
    @apply rounded-lg border p-4 shadow;
  }
}
```

Then rebuild:
```bash
npm run build
```

## WordPress Features

- ✅ Custom logo support
- ✅ Navigation menus (Primary & Footer)
- ✅ Widget areas (Sidebar & Footer)
- ✅ Post thumbnails
- ✅ Custom image sizes
- ✅ HTML5 markup
- ✅ Editor styles
- ✅ Responsive embeds
- ✅ Wide and full alignment support

## Browser Support

Modern browsers (supports CSS Grid, Flexbox, and CSS custom properties):
- Chrome (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- Edge (last 2 versions)

## License

This theme is licensed under the GPL v2 or later.

## Credits

- Built with [Tailwind CSS](https://tailwindcss.com/)
- Component patterns inspired by [shadcn/ui](https://ui.shadcn.com/)
- Typography plugin by [@tailwindcss/typography](https://github.com/tailwindlabs/tailwindcss-typography)
- Forms plugin by [@tailwindcss/forms](https://github.com/tailwindlabs/tailwindcss-forms)

## Support

For issues or questions, please open an issue on the theme repository.
