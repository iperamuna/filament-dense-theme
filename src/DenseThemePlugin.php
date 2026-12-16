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

    protected ?string $sidebarWidth = '15.75rem';

    protected bool $collapsibleSidebar = true;

    protected ?int $defaultPaginationPageOption = 25;

    protected bool $simplePagination = false;

    protected bool $deferTableLoading = false;

    protected ?string $searchDebounce = '500ms';

    protected bool $enableSpa = true;

    protected bool $spaPrefetch = true;

    /**
     * Optional token overrides applied dynamically on `.fi-body` in both light and dark modes.
     *
     * @var array<string, string>
     */
    protected array $cssTokens = [];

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

    public function sidebarWidth(?string $width): static
    {
        $this->sidebarWidth = $width;

        return $this;
    }

    public function collapsibleSidebar(bool $condition = true): static
    {
        $this->collapsibleSidebar = $condition;

        return $this;
    }

    public function defaultPageSize(?int $size): static
    {
        $this->defaultPaginationPageOption = $size;

        return $this;
    }

    public function simplePagination(bool $condition = true): static
    {
        $this->simplePagination = $condition;

        return $this;
    }

    public function deferTableLoading(bool $condition = true): static
    {
        $this->deferTableLoading = $condition;

        return $this;
    }

    public function searchDebounce(?string $debounce = '500ms'): static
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

    /**
     * Override one or more CSS theme tokens (e.g. '--dense-theme-cell-py' => '0.4rem').
     *
     * @param  array<string, string>  $tokens
     */
    public function tokens(array $tokens): static
    {
        $this->cssTokens = array_merge($this->cssTokens, $tokens);

        return $this;
    }

    public function ultraDense(): static
    {
        return $this->tokens([
            '--dense-theme-cell-py' => '0.35rem',
            '--dense-theme-cell-px' => '0.5rem',
            '--dense-theme-control-py' => '0.3125rem',
            '--dense-theme-card-p' => '0.875rem',
            '--dense-theme-topbar-h' => '3rem',
        ]);
    }

    public function register(Panel $panel): void
    {
        if ($this->enableSpa && !$panel->hasSpaMode()) {
            $panel->spa(hasPrefetching: $this->spaPrefetch);
        }

        if ($this->maxContentWidth !== null) {
            $panel->maxContentWidth($this->maxContentWidth);
        }

        if ($this->sidebarWidth !== null) {
            $panel->sidebarWidth($this->sidebarWidth);
        }

        if ($this->collapsibleSidebar) {
            $panel->sidebarCollapsibleOnDesktop();
        }

        if ($this->cssTokens !== []) {
            $panel->renderHook(
                PanelsRenderHook::HEAD_END,
                function (): string {
                    $declarations = [];
                    foreach ($this->cssTokens as $property => $value) {
                        $cleanProp = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string) $property);
                        $cleanVal = trim(str_replace([';', '{', '}', '<', '>'], '', (string) $value));
                        if ($cleanProp !== '' && str_starts_with($cleanProp, '--') && $cleanVal !== '') {
                            $declarations[] = "{$cleanProp}: {$cleanVal};";
                        }
                    }

                    if ($declarations === []) {
                        return '';
                    }

                    return '<style>.fi-body { ' . implode(' ', $declarations) . ' }</style>';
                }
            );
        }
    }

    public function boot(Panel $panel): void
    {
        $pageSize = $this->defaultPaginationPageOption;
        $simplePagination = $this->simplePagination;
        $deferTableLoading = $this->deferTableLoading;
        $searchDebounce = $this->searchDebounce;

        if ($pageSize === null && !$simplePagination && !$deferTableLoading && $searchDebounce === null) {
            return;
        }

        Table::configureUsing(function (Table $table) use ($pageSize, $simplePagination, $deferTableLoading, $searchDebounce): Table {
            if ($pageSize !== null) {
                $table->defaultPaginationPageOption($pageSize);
            }

            if ($simplePagination) {
                $table->paginationMode(PaginationMode::Simple);
            }

            if ($deferTableLoading) {
                $table->deferLoading();
            }

            if ($searchDebounce !== null) {
                $table->searchDebounce($searchDebounce);
            }

            return $table;
        });
    }
}
