<?php

namespace Iperamuna\FilamentDenseTheme;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Enums\Width;
use Filament\Tables\Table;
use Filament\View\PanelsRenderHook;

class DenseThemePlugin implements Plugin
{
    protected Width|Closure|null $maxContentWidth = Width::Full;

    protected ?string $sidebarWidth = '15.75rem';

    protected bool $collapsibleSidebar = true;

    protected ?int $defaultPaginationPageOption = 25;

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
        if ($this->defaultPaginationPageOption !== null) {
            $pageSize = $this->defaultPaginationPageOption;
            Table::configureUsing(fn (Table $table): Table => $table->defaultPaginationPageOption($pageSize));
        }
    }
}
