<?php

namespace App\Filament\Resources\Sales\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SaleInfolist
{
    /** Ümumi endirimin bu sətirə düşən payı (ReturnService ilə eyni düstur) */
    private static function generalShare($item): float
    {
        $sale = $item->sale;
        $itemsSubtotal = (float) $sale->items->sum('total');

        if ($itemsSubtotal <= 0 || (float) $sale->discount <= 0) {
            return 0.0;
        }

        return round(((float) $item->total / $itemsSubtotal) * (float) $sale->discount, 2);
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('sale_number')
                    ->label(__('resource.sale.number'))
                    ->placeholder('-'),

                TextEntry::make('payments.paymentMethod.name')
                    ->label(__('resource.sale.payment'))
                    ->placeholder('-'),

                // Endirimsiz cəm
                TextEntry::make('gross_total')
                    ->label(__('resource.total'))
                    ->state(fn($record) => $record->items->sum(fn($i) => (float) $i->price * (float) $i->quantity))
                    ->money(__('resource.money_icon')),

                // Məhsul endirimləri (varsa)
                TextEntry::make('items_discount')
                    ->label(__('resource.items_discount'))
                    ->state(fn($record) => $record->items->sum('discount_amount'))
                    ->money(__('resource.money_icon'))
                    ->visible(fn($record) => $record->items->sum('discount_amount') > 0),

                // Ümumi (əlavə) endirim (varsa)
                TextEntry::make('discount')
                    ->label(__('resource.discount_add'))
                    ->money(__('resource.money_icon'))
                    ->visible(fn($record) => (float) $record->discount > 0),

                // Yekun
                TextEntry::make('total')
                    ->label(__('resource.result'))
                    ->money(__('resource.money_icon'))
                    ->weight('bold')
                    ->placeholder('-'),

                TextEntry::make('created_at')
                    ->label(__('resource.sale.created_at'))
                    ->dateTime()
                    ->placeholder('-'),

                RepeatableEntry::make('items')
                    ->label(__('resource.products'))
                    ->schema([
                        TextEntry::make('product.name')
                            ->label(__('resource.sale.product')),

                        TextEntry::make('quantity')
                            ->label(__('resource.sale.quantity')),

                        TextEntry::make('price')
                            ->label(__('resource.sale.price'))
                            ->money(__('resource.money_icon')),

                        // Məhsulun öz endirimi (varsa)
                        TextEntry::make('discount_amount')
                            ->label(__('resource.discount'))
                            ->money(__('resource.money_icon'))
                            ->visible(fn($record) => (float) $record->discount_amount > 0),

                        // Ümumi endirimin payı (varsa)
                        TextEntry::make('general_discount_share')
                            ->label(__('resource.discount_add'))
                            ->state(fn($record) => self::generalShare($record))
                            ->money(__('resource.money_icon'))
                            ->visible(fn($record) => (float) $record->sale->discount > 0),

                        // Sətirin yekunu: məhsul endirimi və ümumi endirim payı çıxılmış
                        TextEntry::make('line_final')
                            ->label(__('resource.result'))
                            ->state(fn($record) => round((float) $record->total - self::generalShare($record), 2))
                            ->money(__('resource.money_icon'))
                            ->weight('bold'),
                    ])
                    ->columns(6),
            ]);
    }
}