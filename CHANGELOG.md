# Changelog

All notable changes to `filament-dense-theme` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v1.2.0] - 2026-12-17

### Added & Improved

- Expanded border-radius customization across all Filament containers, tables, headers/footers, modals, dropdowns, repeaters, callouts, notifications, form fields, textareas, rich/markdown/code editors, button groups, pagination bars, checkboxes, and badges (`->badgeRadius()` / `--dense-theme-radius-badge`).
- Applied configured corner radii cleanly across all viewport sizes (both mobile and desktop).

## [v1.1.0] - 2026-12-17

### Added

- **Runtime Layout & Padding Controls**: Added CSS tokens and fluent Closure-capable methods on `DenseThemePlugin`:
  - `->panelPaddingX(...)` (`--dense-theme-panel-px`) for whole panel left & right padding
  - `->panelMaxWidth(...)` (`--dense-theme-panel-max-w`) for optional centered panel max-width
  - `->contentPaddingX(...)` (`--dense-theme-content-px`) & `->contentPaddingY(...)` (`--dense-theme-content-py`) for page content horizontal & vertical padding
  - `->sectionGap(...)`, `->cardPadding(...)`, `->cellPaddingY(...)`, `->topbarHeight(...)`, `->cardRadius(...)`, `->controlRadius(...)`, `->density(...)` (`'ultra' | 'compact' | 'comfortable'`), and `->stripedRows(...)`
- **Reusable Settings Form Schema (`DenseThemeSchema::fields()`)**: Ready-made Filament Form controls so any admin panel or settings page can expose live layout, padding, density, radius, and striped table customization.

## [v1.0.1] - 2026-12-17

### Added & Improved

- Added safe Filament v5 rendering speedups in `DenseThemePlugin`: `->spaMode(bool, prefetch)`, `->searchDebounce(?string)`, opt-in `->simplePagination(bool)` (skips `COUNT(*)`), and opt-in `->deferTableLoading(bool)`.
- Improved CSS paint/layout performance by replacing `backdrop-filter` blur on sticky topbars and applying `contain: layout style` on stat cards and sections plus `text-rendering: optimizeSpeed` on table rows.

## [v1.0.0] - 2026-12-17

### Added

- **Refined High-Density UI Theme (`resources/css/theme.css`)** for Filament v4/v5 across tables, controls, forms, sections, cards, widgets, sidebar, topbar, pagination, tabs, and modals on tablet/desktop while preserving mobile touch spacing.
- **Smooth Light & Dark Mode Polish**: Subtle table row hover states, translucent hairline borders, frosted sticky topbar backdrop, uppercase compact sidebar group headers, active sidebar pill ring + highlight, and zero color/font lock-in.
- **`DenseThemePlugin`** with fluent configuration:
  - `->fullWidth(bool)` (`Width::Full`)
  - `->sidebarWidth(?string)` & `->collapsibleSidebar(bool)`
  - `->defaultPageSize(?int)` (`Table::configureUsing` default pagination)
  - `->tokens(array)` & `->ultraDense()` runtime CSS token customization via `PanelsRenderHook::HEAD_END`.
- **Publishable CSS Asset Tag**: `filament-dense-theme-assets`.
