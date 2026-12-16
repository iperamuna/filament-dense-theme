# Filament Dense Theme

[![Latest Release](https://img.shields.io/github/v/release/iperamuna/filament-dense-theme?style=flat-square&label=release)](https://github.com/iperamuna/filament-dense-theme/releases)
[![Filament](https://img.shields.io/badge/Filament-v4%20%7C%20v5-f59e0b?style=flat-square)](https://filamentphp.com)
[![PHP](https://img.shields.io/badge/PHP-%5E8.2-777BB4?style=flat-square)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg?style=flat-square)](https://github.com/iperamuna/filament-dense-theme/blob/main/LICENSE)

A refined, high-density theme and ergonomics plugin for **Filament v4** and **Filament v5** built for data-heavy operational, billing, and SaaS admin panels—supporting both **light mode** and **dark mode** out of the box without overriding your brand colors, fonts, or icons.

## Features

- **Higher Data Density Without Cramping** — Tightens table row heights, headers, controls, cards, widgets, modals, sidebar navigation, and topbar on tablet/desktop viewports while preserving Filament's comfortable mobile touch spacing.
- **Smooth Light & Dark Mode Polish** — Adds adaptive hairline dividers, subtle table header & row hover tints, frosted sticky topbar backdrop, uppercase compact sidebar group headings, and soft primary-tinted active navigation pills that blend seamlessly with default Filament palettes or custom CSS surface tokens.
- **Zero Brand Lock-In** — Works alongside any Filament color scheme or custom theme file.
- **Ergonomic Panel Plugin (`DenseThemePlugin`)** — Optionally enables full-width content (`Width::Full`), sleek collapsible desktop sidebar (`15.75rem`), 25-row default table pagination, and runtime CSS token presets (`->ultraDense()`, `->tokens([...])`).

## Requirements

- PHP `^8.2` | `^8.3` | `^8.4`
- Laravel `^11.0` | `^12.0` | `^13.0`
- Filament `^4.0` | `^5.0`

## Installation

### 1. Require via Composer

Add the GitHub VCS repository to your project's `composer.json` and install `^1.0`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/iperamuna/filament-dense-theme.git"
        }
    ],
    "require": {
        "iperamuna/filament-dense-theme": "^1.0"
    }
}
```

Then run:

```bash
composer update iperamuna/filament-dense-theme
```

> Or, once registered on [Packagist](https://packagist.org/packages/submit): `composer require iperamuna/filament-dense-theme`

### 2. Import the Theme Stylesheet

Create or open your panel's custom theme stylesheet (e.g. `resources/css/filament/admin/theme.css` created with `php artisan make:filament-theme`) and import `filament-dense-theme` after Filament's base theme:

```css
@import '../../../../vendor/filament/filament/resources/css/theme.css';
@import '../../../../vendor/iperamuna/filament-dense-theme/resources/css/theme.css';
```

Register your panel Vite theme (if not already registered) and rebuild assets:

```bash
npm run build
```

### 3. Register `DenseThemePlugin` on Your Panel

```php
use Iperamuna\FilamentDenseTheme\DenseThemePlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->viteTheme('resources/css/filament/admin/theme.css')
        ->plugin(DenseThemePlugin::make());
}
```

## Configuration

### Fluent Plugin Options

Every option accepts a static value or a `Closure` evaluated at render time (for example reading from database settings):

```php
DenseThemePlugin::make()
    ->density('compact')              // Presets: 'ultra', 'compact', 'comfortable'
    ->panelPaddingX('0px')            // Left & right outer padding around the whole panel
    ->panelMaxWidth('none')           // Optional max width (e.g. '1600px', '1440px', 'none')
    ->contentPaddingX('20px')         // Left & right padding on page content
    ->contentPaddingY('18px')         // Top & bottom padding on page content
    ->sectionGap('18px')              // Vertical gap between sections and widgets
    ->cardPadding('16px')             // Internal card & widget padding
    ->cellPaddingY('7px')             // Table row vertical padding
    ->topbarHeight('52px')            // Sticky topbar height
    ->sidebarWidth('15.75rem')        // Narrower desktop sidebar (default: '15.75rem')
    ->collapsibleSidebar(true)        // Desktop collapsible icon sidebar (default: true)
    ->cardRadius('10px')              // Table, card, section & modal corner radius
    ->controlRadius('7px')            // Field, input, button & tab corner radius
    ->badgeRadius('6px')              // Badge corner radius (use '9999px' for full pills)
    ->stripedRows(false)              // Subtle alternating table row tint (light & dark safe)
    ->defaultPageSize(25)             // Default table rows per page (null to keep Filament default)
    ->spaMode(true, prefetch: true)   // Enable SPA mode with hover prefetching if not set
    ->searchDebounce('500ms')         // Debounce table search inputs
    ->simplePagination(false)         // Set true to skip COUNT(*) queries on huge tables
    ->deferTableLoading(false);       // Set true to defer initial table SQL until loaded
```

### Reusable Settings Schema (`DenseThemeSchema`)

Drop `DenseThemeSchema::fields()` into any Filament settings form or resource page to let admins customize layout, padding, density, radii, and striped rows from the UI:

```php
use Iperamuna\FilamentDenseTheme\Support\DenseThemeSchema;

// Inside your Settings page schema:
...DenseThemeSchema::fields()
```

### Customizing CSS Tokens

Override any token via `->tokens([...])` on the plugin or directly inside CSS after the import (applies cleanly to both light and dark modes):

```css
.fi-body {
    --dense-theme-cell-py: 0.45rem;
    --dense-theme-cell-px: 0.625rem;
    --dense-theme-control-py: 0.375rem;
    --dense-theme-card-p: 1rem;
    --dense-theme-topbar-h: 3.25rem;
    --dense-theme-radius-card: 0.625rem;
    --dense-theme-radius-control: 0.4375rem;
}
```

| Token | Controls | Default |
| --- | --- | --- |
| `--dense-theme-panel-px` | Whole panel left & right padding | `0px` |
| `--dense-theme-panel-max-w` | Whole panel max width | `none` |
| `--dense-theme-content-px` | Page content left & right padding | `1.25rem` |
| `--dense-theme-content-py` | Page content top & bottom padding | `1.125rem` |
| `--dense-theme-section-gap` | Vertical gap between sections & widgets | `1.125rem` |
| `--dense-theme-cell-py` | Table row vertical padding | `0.45rem` |
| `--dense-theme-cell-px` | Table cell horizontal padding | `0.625rem` |
| `--dense-theme-control-py` | Button & input vertical padding | `0.375rem` |
| `--dense-theme-card-p` | Section, card, and widget padding | `1rem` |
| `--dense-theme-topbar-h` | Topbar height | `3.25rem` |
| `--dense-theme-radius-card` | Tables, cards, sections, modals, dropdowns | `0.625rem` |
| `--dense-theme-radius-control` | Fields, inputs, buttons, tabs, sidebar items | `0.4375rem` |
| `--dense-theme-radius-badge` | Status and count badges | `0.375rem` |
| `--dense-theme-stripe-bg` | Even table row stripe tint | `transparent` |

To verify the stylesheet loaded cleanly in your browser console:

```js
getComputedStyle(document.body).getPropertyValue('--dense-theme-layer-order')
```

## Changelog

Please see [CHANGELOG](https://github.com/iperamuna/filament-dense-theme/blob/main/CHANGELOG.md) for recent changes.

## License

The MIT License (MIT). Please see [License File](https://github.com/iperamuna/filament-dense-theme/blob/main/LICENSE) for more information.
