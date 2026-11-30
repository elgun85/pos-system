<?php

namespace App\Filament\Resources\Inventories\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InventoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('product.name')
                    ->label(__('resource.inventory.product.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('product.brand.name')
                    ->label(__('resource.inventory.brand.name'))
                    ->sortable(),

                TextColumn::make('product.cost_price')
                    ->label(__('resource.product.cost_price'))
                    ->prefix(__('resource.prefix'))
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('product.sale_price')
                    ->label(__('resource.inventory.sale_cost'))
                    ->prefix(__('resource.prefix'))
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label(__('resource.inventory.quantity'))
                    ->numeric()
                    ->badge()
                    ->color(fn($state) => match (true) {

                        $state == 0 => 'danger',

                        $state <= 5 => 'warning',

                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('expected_profit')
                    ->label(__('resource.inventory.expected_profit'))
                    ->state(function ($record): float {
                        $cost = (float) ($record->product?->cost_price ?? 0);
                        $sale = (float) ($record->product?->sale_price ?? 0);

                        return round((float) $record->quantity * ($sale - $cost), 2);
                    })
                    ->numeric(decimalPlaces: 2)
                    ->prefix(__('resource.prefix') . ' ')
                    ->color(fn($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray'))
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->orderBy(
                            Product::query()
                                ->selectRaw('inventories.quantity * (COALESCE(products.sale_price, 0) - COALESCE(products.cost_price, 0))')
                                ->whereColumn('products.id', 'inventories.product_id')
                                ->limit(1),
                            $direction
                        );
                    }),



                TextColumn::make('created_at')
                    ->label(__('resource.inventory.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(__('resource.inventory.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
