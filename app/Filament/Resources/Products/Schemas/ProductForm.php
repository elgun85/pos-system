<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;


class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make(__('resource.product.details'))
                    ->schema([
                        TextInput::make('sku')
                            ->label(__('resource.product.sku'))
                            ->unique(ignoreRecord: true) // Bazada təkrarlanmasın
                            ->autofocus()
                            ->required()
                            ->suffixAction(
                                Action::make('generateBarcode')
                                    ->icon('heroicon-m-arrow-path')
                                    ->tooltip(__('resource.generate_barcode'))
                                    ->action(function (Set $set) {
                                        do {
                                            // Məsələn: 200 ilə başlayan 13 rəqəmli daxili barkod formatı
                                            $randomBarcode = '200' . rand(1000000002, 9999999999);
                                        } while (Product::where('sku', $randomBarcode)->exists()); // Bazada varsa, yenidən yoxla

                                        // Tapılan unikal barkodu input xanasına yazdırırıq
                                        $set('sku', $randomBarcode);
                                    })
                            ),

                        TextInput::make('name')
                            ->label(__('resource.product.name'))
                            ->unique(ignoreRecord: true) // Bazada təkrarlanmasın
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('name', mb_convert_case($state, MB_CASE_TITLE, 'UTF-8'));
                            })
                            ->maxLength(255)
                            ->required(),

                        TextInput::make('cost_price')
                            ->label(__('resource.product.cost_price'))
                            ->numeric()
                            ->minValue(0)
                            ->prefix(__('resource.prefix')),

                        TextInput::make('sale_price')
                            ->label(__('resource.product.sale_price'))
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix(__('resource.prefix')),
                        FileUpload::make('image')
                            ->label(__('resource.product.image'))
                            ->disk('public')
                            ->directory('products')
                            ->maxSize(4096)
                            ->imageEditor()
                            ->reorderable()
                            ->openable()
                            ->deletable(true)
                            ->placeholder(__('resource.noImage'))
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp']),
                    ]),




                Section::make(__('resource.product.main_det'))
                    ->schema([
                        Select::make('category_id')
                            ->label(__('resource.product.category.name'))
                            ->relationship('category', 'name')
                            ->preload()
                            ->native(false)
                            ->searchable()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label(__('resource.category.name'))
                                    ->required()
                                    ->unique('categories', 'name'),

                                Select::make('parent_id')
                                    ->label(__('resource.category.parent.name'))
                                    ->relationship('parent', 'name')
                                    ->nullable()
                                    ->preload()
                                    ->required()
                                    ->searchable(),

                                Toggle::make('status')
                                    ->label(__('resource.status'))
                                    ->default(true)
                            ]),
                        Select::make('brand_id')
                            ->label(__('resource.product.brand.name'))
                            ->relationship('brand', 'name')
                            ->preload()
                            ->native(false)
                            ->searchable()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label(__('resource.brand.name'))
                                    ->required()
                                    ->unique('brands', 'name'),

                                Toggle::make('status')
                                    ->label(__('resource.status'))
                                    ->default(true)
                            ]),

                        Select::make('status')
                            ->label(__('resource.status'))
                            ->options(['active' => __('resource.active'), 'inactive' => __('resource.inactive')])
                            ->default('active')
                            ->required(),

                        Toggle::make('is_favorite')
                            ->label(__('resource.product.favorite'))
                            ->onIcon('heroicon-s-star'),
                    ]),
            ]);
    }
}
