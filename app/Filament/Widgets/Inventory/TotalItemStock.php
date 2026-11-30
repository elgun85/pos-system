<?php

namespace App\Filament\Widgets\Inventory;

use App\Models\Inventory;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalItemStock extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';


    protected function getStats(): array
    {

        $totals = Product::query()
            ->join('inventories', 'inventories.product_id', '=', 'products.id')
            ->where('inventories.quantity', '>', 0)
            ->activeProduct()
            ->selectRaw('
 COUNT(DISTINCT products.id) as product_types,
        COALESCE(SUM(inventories.quantity), 0) as total_qty,
        COALESCE(SUM(inventories.quantity * products.cost_price), 0) as total_cost,
        COALESCE(SUM(inventories.quantity * products.sale_price), 0) as total_sale

        ')

            ->first();

        $qty = (float) $totals->total_qty;
        $cost = (float) $totals->total_cost;
        $sale = (float) $totals->total_sale;
        $profit = round($sale - $cost, 2);
        $margin = $sale > 0 ? round($profit / $sale * 100, 1) : 0;






        return [
            Stat::make(__('resource.taotalStock'), number_format($qty, 0, ',', ' '))
                ->description(__('resource.productTypes'), ['count' => $totals->products_types])
                ->descriptionIcon(Heroicon::OutlinedCube)
                ->color('info'),
            Stat::make(__('resource.inventoryCost'), $this->money($cost))
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('warning'),

            Stat::make(__('resource.potentialValue'), $this->money($sale))
                ->descriptionIcon(Heroicon::OutlinedCurrencyDollar)
                ->color('primary'),

            Stat::make(__('resource.potentialProfit'), $this->money($profit))
                ->description(__('resource.profitMargin') . ': ' . $margin . '%')
                ->descriptionIcon($profit >= 0 ? Heroicon::OutlinedArrowTrendingUp : Heroicon::OutlinedArrowTrendingDown)
                ->color($profit >= 0 ? 'success' : 'danger'),

        ];
    }
    private function money(float $value): string
    {
        return __('resource.prefix') . ' ' . number_format($value, 2, '.', ' ');
    }
}
