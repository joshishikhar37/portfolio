# Theming Guide — Customize Your Portfolio

This project uses a centralized theming system. All typography, colors, spacing, and component styling can be customized from a single file: `assets/css/theme-config.css`.

## Quick Start: Change Colors

Open `assets/css/theme-config.css` and modify these variables under `--color-*`:

```css
:root {
  --color-primary: #e87532;        /* Change your brand color */
  --color-primary-dark: #d1651f;   /* Hover state */
  --color-primary-light: #f0924f;  /* Lighter variant */
  --color-background: #ffffff;     /* Page background */
  --color-heading: #0f2943;        /* Heading text color */
  --color-text-primary: #0a0f14;   /* Body text color */
}
```

**Changes take effect immediately** across all pages without editing HTML or multiple CSS files.

---

## Complete Theming Variables

### Typography

```css
--font-family-base: "Roboto", ...;        /* Body text font */
--font-family-heading: "Questrial", ...;  /* Headings font */
--font-family-nav: "Noto Sans", ...;      /* Navigation font */

--font-size-base: 16px;
--font-weight-normal: 400;
--font-weight-bold: 700;
--line-height-base: 1.6;
```

Change these to use Google Fonts, custom fonts, or different sizes.

### Color Palette

```css
/* Primary Brand Colors */
--color-primary: #e87532;
--color-primary-dark: #d1651f;
--color-primary-light: #f0924f;

/* Neutral Colors */
--color-background: #ffffff;
--color-text-primary: #0a0f14;
--color-text-secondary: #5a6c7d;
--color-heading: #0f2943;

/* Status Colors */
--color-success: #059652;
--color-error: #df1529;
--color-warning: #ffb81c;
--color-info: #0099e8;
```

### Spacing

```css
--spacing-xs: 0.25rem;
--spacing-sm: 0.5rem;
--spacing-md: 1rem;
--spacing-lg: 1.5rem;
--spacing-xl: 2rem;
--spacing-2xl: 3rem;
--spacing-3xl: 4rem;

--gap-container: 2rem;     /* Container width padding */
--gap-section: 1.25rem;    /* Gap between section elements */
--gap-column: 2rem;        /* Column gap in grids */
```

### Border & Radius

```css
--border-radius-sm: 4px;
--border-radius-md: 8px;
--border-radius-lg: 12px;
--border-radius-xl: 16px;
--border-radius-full: 50%;
```

### Component-Specific

```css
/* Header */
--header-background: var(--color-background);
--header-container-bg: var(--color-surface);
--header-container-border-radius: 50px;
--header-container-shadow: var(--shadow-md);

/* Buttons */
--btn-primary-bg: var(--color-primary);
--btn-primary-text: #ffffff;
--btn-primary-hover-bg: var(--color-primary-dark);
--btn-padding: 12px 28px;
--btn-border-radius: var(--border-radius-md);

/* Forms */
--form-input-bg: var(--color-surface);
--form-input-border: var(--color-border);
--form-input-focus-border: var(--color-primary);
--form-input-padding: 12px 16px;

/* Portfolio Grid */
--portfolio-columns: 2;
--portfolio-column-gap: var(--gap-column);
--portfolio-item-gap: var(--spacing-xl);
```

---

## Built-in Theme Presets

The file includes three ready-made themes you can enable by adding a class to the `<body>` tag.

### 1. Modern Minimal Theme

Add `theme-minimal` class to your `<body>`:

```html
<body class="theme-minimal">
```

**Features:**
- Dark, professional colors (#2c3e50)
- Minimal shadows and borders
- Clean typography

### 2. Vibrant Theme

Add `theme-vibrant` class:

```html
<body class="theme-vibrant">
```

**Features:**
- Bright orange/red primary (#ff6b35)
- Vibrant accent colors
- Larger, bolder typography

### 3. Professional Theme

Add `theme-professional` class:

```html
<body class="theme-professional">
```

**Features:**
- Corporate blue primary (#003d82)
- Serif font (Georgia)
- Refined, elegant styling

---

## Create Your Own Theme Preset

Add a new theme class to `theme-config.css`:

```css
.theme-my-custom {
  --color-primary: #5c2d91;
  --color-primary-dark: #3d1a5f;
  --color-primary-light: #7d4ba8;
  --color-background: #f5f1fa;
  --font-family-heading: "Georgia", serif;
  --section-title-size: 44px;
  --border-radius-lg: 20px;
}
```

Then use it:

```html
<body class="theme-my-custom">
```

---

## Dark Mode

Built-in dark mode support. Add `dark-background` class:

```html
<body class="dark-background">
```

Or combine with a theme preset:

```html
<body class="theme-vibrant dark-background">
```

This automatically adjusts all colors for dark backgrounds.

---

## Component Styling

### Section Title

The section title size is controlled globally:

```css
--section-title-size: 36px;
--section-title-weight: var(--font-weight-bold);
```

All `<h2>` tags in sections will use this size automatically.

### Button Styling

All buttons use these variables:

```css
--btn-primary-bg: var(--color-primary);
--btn-primary-hover-bg: var(--color-primary-dark);
--btn-padding: 12px 28px;
--btn-border-radius: var(--border-radius-md);
```

Modify these and all buttons update instantly.

### Form Inputs

```css
--form-input-bg: var(--color-surface);
--form-input-border: var(--color-border);
--form-input-focus-border: var(--color-primary);
--form-input-padding: 12px 16px;
--form-input-focus-shadow: 0 0 0 3px rgba(232, 117, 50, 0.1);
```

### Portfolio Grid

```css
--portfolio-columns: 2;           /* Change to 3 for 3-column layout */
--portfolio-column-gap: 2rem;     /* Spacing between columns */
--portfolio-item-gap: 2rem;       /* Spacing between items */
```

---

## Responsive Adjustments

The theme includes responsive breakpoints that automatically scale spacing and typography:

```css
@media (max-width: 768px) {
  :root {
    --font-size-base: 15px;
    --section-title-size: 28px;
    --spacing-xl: 1.5rem;
  }
}

@media (max-width: 576px) {
  :root {
    --font-size-base: 14px;
    --section-title-size: 24px;
    --portfolio-columns: 1;  /* Single column on mobile */
  }
}
```

---

## Examples

### Example 1: Change Primary Color

Find this in `theme-config.css`:

```css
--color-primary: #e87532;
```

Change to:

```css
--color-primary: #00d4aa;  /* Teal */
```

All buttons, links, and accents become teal instantly.

### Example 2: Use a Different Font

```css
--font-family-base: "Georgia", serif;
--font-family-heading: "Playfair Display", serif;
```

Import from Google Fonts and update the variables.

### Example 3: Increase Spacing

For a more spacious layout:

```css
--spacing-xl: 3rem;        /* was 2rem */
--spacing-2xl: 4rem;       /* was 3rem */
--gap-column: 3rem;        /* was 2rem */
--section-padding: 80px 0; /* was 60px */
```

### Example 4: Make Rounded Corners More Rounded

```css
--border-radius-lg: 24px;  /* was 12px */
--border-radius-xl: 32px;  /* was 16px */
--header-container-border-radius: 100px; /* was 50px */
```

---

## Tips & Best Practices

1. **Keep it Consistent**: Use CSS variables throughout rather than hardcoding colors.
2. **Test on Mobile**: Remember to test how changes look on mobile (breakpoints at 576px and 768px).
3. **Contrast**: Ensure text color has enough contrast with background for accessibility.
4. **Colors**: Use a tool like Coolors.co or Adobe Color to find complementary color schemes.
5. **Typography**: Pair fonts well (e.g., sans-serif body + serif headings).
6. **Backup**: Save your custom `theme-config.css` before updating the template.

---

## Need Help?

- **Colors not changing?** Clear your browser cache (Ctrl+Shift+Delete).
- **Mobile looks different?** Check the responsive breakpoints and adjust as needed.
- **Want more control?** Edit `assets/css/main.css` directly for component-specific overrides.

Enjoy theming! 🎨
