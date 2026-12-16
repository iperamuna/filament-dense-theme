<?php

namespace Iperamuna\FilamentDenseTheme;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Enums\Width;
use Filament\Tables\Enums\PaginationMode;
use Filament\Tables\Table;
use Filament\View\PanelsRenderHook;

class DenseThemePlugin implements Plugin
{
    protected Width|Closure|null $maxContentWidth = Width::Full;

    protected string|Closure|null $sidebarWidth = '15.75rem';

    protected bool|Closure $collapsibleSidebar = true;

    protected int|Closure|null $defaultPaginationPageOption = 25;

    protected bool|Closure $simplePagination = false;

    protected bool|Closure $deferTableLoading = false;

    protected string|Closure|null $searchDebounce = '500ms';

    protected bool $enableSpa = true;

    protected bool $spaPrefetch = true;

    protected string|Closure|null $densityPreset = null;

    protected string|Closure|null $panelPaddingX = null;

    protected string|Closure|null $panelMaxWidth = null;

    protected string|Closure|null $contentPaddingX = null;

    protected string|Closure|null $contentPaddingY = null;

    protected string|Closure|null $sectionGap = null;

    protected string|Closure|null $cardPadding = null;

    protected string|Closure|null $cellPaddingY = null;

    protected string|Closure|null $topbarHeight = null;

    protected string|Closure|null $cardRadius = null;

    protected string|Closure|null $controlRadius = null;

    protected string|Closure|null $badgeRadius = null;

    protected bool|Closure $stripedRows = false;

    /**
     * Optional token overrides applied dynamically on `.fi-body` in both light and dark modes.
     *
     * @var array<string, string>|Closure|null
     */
    protected array|Closure|null $cssTokens = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'filament-dense-theme';
    }

    public function fullWidth(bool $condition = true): static
    {
        $this->maxContentWidth = $condition ? Width::Full : null;

        return $this;
    }

    public function maxContentWidth(Width|Closure|null $width): static
    {
        $this->maxContentWidth = $width;

        return $this;
    }

    public function sidebarWidth(string|Closure|null $width): static
    {
        $this->sidebarWidth = $width;

        return $this;
    }

    public function collapsibleSidebar(bool|Closure $condition = true): static
    {
        $this->collapsibleSidebar = $condition;

        return $this;
    }

    public function defaultPageSize(int|Closure|null $size): static
    {
        $this->defaultPaginationPageOption = $size;

        return $this;
    }

    public function simplePagination(bool|Closure $condition = true): static
    {
        $this->simplePagination = $condition;

        return $this;
    }

    public function deferTableLoading(bool|Closure $condition = true): static
    {
        $this->deferTableLoading = $condition;

        return $this;
    }

    public function searchDebounce(string|Closure|null $debounce = '500ms'): static
    {
        $this->searchDebounce = $debounce;

        return $this;
    }

    public function spaMode(bool $condition = true, bool $prefetch = true): static
    {
        $this->enableSpa = $condition;
        $this->spaPrefetch = $prefetch;

        return $this;
    }

    public function density(string|Closure|null $preset): static
    {
        $this->densityPreset = $preset;

        return $this;
    }

    public function panelPaddingX(string|Closure|null $padding): static
    {
        $this->panelPaddingX = $padding;

        return $this;
    }

    public function panelMaxWidth(string|Closure|null $maxWidth): static
    {
        $this->panelMaxWidth = $maxWidth;

        return $this;
    }

    public function contentPaddingX(string|Closure|null $padding): static
    {
        $this->contentPaddingX = $padding;

        return $this;
    }

    public function contentPaddingY(string|Closure|null $padding): static
    {
        $this->contentPaddingY = $padding;

        return $this;
    }

    public function sectionGap(string|Closure|null $gap): static
    {
        $this->sectionGap = $gap;

        return $this;
    }

    public function cardPadding(string|Closure|null $padding): static
    {
        $this->cardPadding = $padding;

        return $this;
    }

    public function cellPaddingY(string|Closure|null $padding): static
    {
        $this->cellPaddingY = $padding;

        return $this;
    }

    public function topbarHeight(string|Closure|null $height): static
    {
        $this->topbarHeight = $height;

        return $this;
    }

    public function cardRadius(string|Closure|null $radius): static
    {
        $this->cardRadius = $radius;

        return $this;
    }

    public function controlRadius(string|Closure|null $radius): static
    {
        $this->controlRadius = $radius;

        return $this;
    }

    public function badgeRadius(string|Closure|null $radius): static
    {
        $this->badgeRadius = $radius;

        return $this;
    }

    public function stripedRows(bool|Closure $condition = true): static
    {
        $this->stripedRows = $condition;

        return $this;
    }

    /**
     * Override CSS theme tokens statically or via a Closure evaluated on render.
     *
     * @param  array<string, string>|Closure  $tokens
     */
    public function tokens(array|Closure $tokens): static
    {
        $this->cssTokens = $tokens;

        return $this;
    }

    public function ultraDense(): static
    {
        return $this->density('ultra');
    }

    public function register(Panel $panel): void
    {
        if ($this->enableSpa && !$panel->hasSpaMode()) {
            $panel->spa(hasPrefetching: $this->spaPrefetch);
        }

        if ($this->maxContentWidth !== null) {
            $panel->maxContentWidth($this->maxContentWidth);
        }

        $resolvedSidebarWidth = $this->resolveValue($this->sidebarWidth);
        if (is_string($resolvedSidebarWidth) && $resolvedSidebarWidth !== '') {
            $panel->sidebarWidth($resolvedSidebarWidth);
        }

        if ($this->resolveValue($this->collapsibleSidebar)) {
            $panel->sidebarCollapsibleOnDesktop();
        }

        $panel->renderHook(
            PanelsRenderHook::HEAD_END,
            fn (): string => $this->renderTokenStyleTag()
        );
    }

    public function boot(Panel $panel): void
    {
        $pageSizeResolver = $this->defaultPaginationPageOption;
        $simplePaginationResolver = $this->simplePagination;
        $deferLoadingResolver = $this->deferTableLoading;
        $searchDebounceResolver = $this->searchDebounce;

        Table::configureUsing(function (Table $table) use (
            $pageSizeResolver,
            $simplePaginationResolver,
            $deferLoadingResolver,
            $searchDebounceResolver
        ): Table {
            $pageSize = $this->resolveValue($pageSizeResolver);
            if (is_int($pageSize) && $pageSize > 0) {
                $table->defaultPaginationPageOption($pageSize);
            }

            if ($this->resolveValue($simplePaginationResolver)) {
                $table->paginationMode(PaginationMode::Simple);
            }

            if ($this->resolveValue($deferLoadingResolver)) {
                $table->deferLoading();
            }

            $debounce = $this->resolveValue($searchDebounceResolver);
            if (is_string($debounce) && $debounce !== '') {
                $table->searchDebounce($debounce);
            }

            return $table;
        });
    }

    /**
     * Resolve effective CSS tokens from density preset, fluent setters, and custom tokens.
     *
     * @return array<string, string>
     */
    public function resolveCssTokens(): array
    {
        $tokens = [];

        $preset = $this->resolveValue($this->densityPreset);
        if ($preset === 'ultra') {
            $tokens = [
                '--dense-theme-cell-py' => '0.35rem',
                '--dense-theme-cell-px' => '0.5rem',
                '--dense-theme-control-py' => '0.3125rem',
                '--dense-theme-card-p' => '0.875rem',
                '--dense-theme-topbar-h' => '3rem',
                '--dense-theme-content-py' => '0.875rem',
                '--dense-theme-section-gap' => '0.875rem',
            ];
        } elseif ($preset === 'comfortable') {
            $tokens = [
                '--dense-theme-cell-py' => '0.625rem',
                '--dense-theme-cell-px' => '0.75rem',
                '--dense-theme-control-py' => '0.4375rem',
                '--dense-theme-card-p' => '1.25rem',
                '--dense-theme-topbar-h' => '3.75rem',
                '--dense-theme-content-py' => '1.5rem',
                '--dense-theme-section-gap' => '1.5rem',
            ];
        }

        $mapped = [
            '--dense-theme-panel-px' => $this->resolveValue($this->panelPaddingX),
            '--dense-theme-panel-max-w' => $this->resolveValue($this->panelMaxWidth),
            '--dense-theme-content-px' => $this->resolveValue($this->contentPaddingX),
            '--dense-theme-content-py' => $this->resolveValue($this->contentPaddingY),
            '--dense-theme-section-gap' => $this->resolveValue($this->sectionGap),
            '--dense-theme-card-p' => $this->resolveValue($this->cardPadding),
            '--dense-theme-cell-py' => $this->resolveValue($this->cellPaddingY),
            '--dense-theme-topbar-h' => $this->resolveValue($this->topbarHeight),
            '--dense-theme-radius-card' => $this->resolveValue($this->cardRadius),
            '--dense-theme-radius-control' => $this->resolveValue($this->controlRadius),
            '--dense-theme-radius-badge' => $this->resolveValue($this->badgeRadius),
        ];

        foreach ($mapped as $key => $val) {
            if (is_string($val) && trim($val) !== '') {
                $tokens[$key] = trim($val);
            }
        }

        if ($this->resolveValue($this->stripedRows)) {
            $tokens['--dense-theme-stripe-bg'] = 'var(--dense-theme-surface-subtle)';
        }

        $extraTokens = $this->resolveValue($this->cssTokens);
        if (is_array($extraTokens)) {
            foreach ($extraTokens as $key => $val) {
                if (is_string($key) && is_string($val) && trim($val) !== '') {
                    $tokens[$key] = trim($val);
                }
            }
        }

        return $tokens;
    }

    protected function renderTokenStyleTag(): string
    {
        $tokens = $this->resolveCssTokens();
        if ($tokens === []) {
            return '';
        }

        $declarations = [];
        foreach ($tokens as $property => $value) {
            $cleanProp = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string) $property);
            $cleanVal = trim(str_replace([';', '{', '}', '<', '>'], '', (string) $value));
            if ($cleanProp !== '' && str_starts_with($cleanProp, '--') && $cleanVal !== '') {
                $declarations[] = "{$cleanProp}: {$cleanVal};";
            }
        }

        if ($declarations === []) {
            return '';
        }

        return '<style data-dense-theme-tokens>.fi-body { ' . implode(' ', $declarations) . ' }</style>';
    }

    protected function resolveValue(mixed $value): mixed
    {
        return $value instanceof Closure ? $value() : $value;
    }
}
