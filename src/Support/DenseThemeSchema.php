<?php

namespace Iperamuna\FilamentDenseTheme\Support;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class DenseThemeSchema
{
    /**
     * Preset CSS length values safe for direct injection into CSS custom properties.
     *
     * @return array<string, string>
     */
    public static function paddingOptions(): array
    {
        return [
            '0px' => '0px (None)',
            '8px' => '8px (Tight)',
            '12px' => '12px (Compact)',
            '16px' => '16px (Snug)',
            '20px' => '20px (Balanced)',
            '24px' => '24px (Medium)',
            '32px' => '32px (Wide)',
            '48px' => '48px (Relaxed)',
            '64px' => '64px (Spacious)',
        ];
    }

    /**
     * Standard Filament form fields for customizing Dense Theme layout & appearance.
     *
     * @return array<int, Field>
     */
    public static function fields(string $prefix = 'dense_theme_'): array
    {
        return [
            Select::make("{$prefix}density")
                ->label('Admin Density Preset')
                ->options([
                    'ultra' => 'Ultra Compact (Maximum Data Density)',
                    'compact' => 'Compact (Default Balanced Density)',
                    'comfortable' => 'Comfortable (Relaxed Spacing)',
                ])
                ->default('compact')
                ->required(),

            Select::make("{$prefix}panel_padding_x")
                ->label('Whole Panel Left & Right Padding')
                ->helperText('Adds horizontal outer spacing around the entire admin panel shell (topbar + sidebar + content).')
                ->options(self::paddingOptions())
                ->default('0px')
                ->required(),

            Select::make("{$prefix}panel_max_width")
                ->label('Whole Panel Max Width')
                ->helperText('Constrains and centers the entire admin panel on ultrawide displays.')
                ->options([
                    'none' => 'Full Width (100%)',
                    '1800px' => '1800px (Ultrawide)',
                    '1600px' => '1600px (Wide Desktop)',
                    '1440px' => '1440px (Standard Desktop)',
                    '1280px' => '1280px (Boxed)',
                ])
                ->default('none')
                ->required(),

            Select::make("{$prefix}content_padding_x")
                ->label('Page Content Left & Right Padding')
                ->helperText('Horizontal padding inside the main admin page content area.')
                ->options(self::paddingOptions())
                ->default('20px')
                ->required(),

            Select::make("{$prefix}content_padding_y")
                ->label('Page Content Top & Bottom Padding')
                ->options([
                    '8px' => '8px (Tight)',
                    '12px' => '12px (Compact)',
                    '18px' => '18px (Default)',
                    '24px' => '24px (Relaxed)',
                    '32px' => '32px (Spacious)',
                ])
                ->default('18px')
                ->required(),

            Select::make("{$prefix}section_gap")
                ->label('Section & Widget Vertical Gap')
                ->options([
                    '10px' => '10px (Tight)',
                    '14px' => '14px (Compact)',
                    '18px' => '18px (Default)',
                    '24px' => '24px (Relaxed)',
                ])
                ->default('18px')
                ->required(),

            Select::make("{$prefix}card_padding")
                ->label('Card & Widget Internal Padding')
                ->options([
                    '10px' => '10px (Tight)',
                    '12px' => '12px (Compact)',
                    '16px' => '16px (Default)',
                    '20px' => '20px (Relaxed)',
                    '24px' => '24px (Filament Default)',
                ])
                ->default('16px')
                ->required(),

            Select::make("{$prefix}cell_padding_y")
                ->label('Table Row Vertical Padding')
                ->options([
                    '4px' => '4px (Ultra Dense)',
                    '7px' => '7px (Compact Default)',
                    '10px' => '10px (Balanced)',
                    '14px' => '14px (Filament Default)',
                ])
                ->default('7px')
                ->required(),

            Select::make("{$prefix}sidebar_width")
                ->label('Sidebar Width')
                ->options([
                    '13.5rem' => 'Narrow (216px)',
                    '14.75rem' => 'Compact (236px)',
                    '15.75rem' => 'Default (252px)',
                    '17rem' => 'Wide (272px)',
                    '18.5rem' => 'Extra Wide (296px)',
                ])
                ->default('15.75rem')
                ->required(),

            Select::make("{$prefix}topbar_height")
                ->label('Topbar Height')
                ->options([
                    '44px' => '44px (Ultra Slim)',
                    '52px' => '52px (Default Compact)',
                    '60px' => '60px (Balanced)',
                    '64px' => '64px (Filament Default)',
                ])
                ->default('52px')
                ->required(),

            Select::make("{$prefix}card_radius")
                ->label('Table, Card, Section & Modal Corner Radius')
                ->options([
                    '' => 'Preset Default (10px)',
                    '0px' => 'Sharp (0px)',
                    '4px' => 'Subtle (4px)',
                    '8px' => 'Snug (8px)',
                    '10px' => 'Smooth (10px)',
                    '14px' => 'Rounded (14px)',
                ])
                ->default(''),

            Select::make("{$prefix}control_radius")
                ->label('Field, Input, Button & Tab Corner Radius')
                ->options([
                    '' => 'Preset Default (7px)',
                    '0px' => 'Sharp (0px)',
                    '4px' => 'Subtle (4px)',
                    '7px' => 'Smooth (7px)',
                    '10px' => 'Rounded (10px)',
                    '9999px' => 'Full Pill (9999px)',
                ])
                ->default(''),

            Select::make("{$prefix}badge_radius")
                ->label('Badge Corner Radius')
                ->options([
                    '' => 'Preset Default (6px)',
                    '0px' => 'Sharp (0px)',
                    '4px' => 'Subtle (4px)',
                    '6px' => 'Smooth (6px)',
                    '9999px' => 'Pill (9999px)',
                ])
                ->default(''),

            Select::make("{$prefix}default_page_size")
                ->label('Default Table Rows Per Page')
                ->options([
                    '10' => '10 rows',
                    '15' => '15 rows',
                    '25' => '25 rows',
                    '50' => '50 rows',
                ])
                ->default('25')
                ->required(),

            Toggle::make("{$prefix}striped_rows")
                ->label('Striped Table Rows')
                ->helperText('Adds a subtle alternating background tint to even table rows in light and dark modes.')
                ->default(false),
        ];
    }
}
