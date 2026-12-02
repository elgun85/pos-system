<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\Inventory\TotalItemStock;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class InventoryOverview extends Page
{
     use HasPageShield;
     
    public static function getNavigationGroup(): string
    {
        return __('resource.navigationGroup.analyse');
    }

    public static function getNavigationLabel(): string
    {
        return __('resource.invenOverview.navigationLabel');
    }

    public function getTitle(): string
    {
        return __('resource.invenOverview.pluralModelLabel');
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ChartPie;

    protected function getHeaderWidgets(): array
    {
        return [
            TotalItemStock::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    protected string $view = 'filament.pages.inventory-overview';
}