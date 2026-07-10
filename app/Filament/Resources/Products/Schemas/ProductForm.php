<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Components\Form\ProductSeoField;
use App\Components\Form\SeoField;
use App\Enum\ProductType;
use CodeWithDennis\FilamentSelectTree\SelectTree;
use Daljo25\FilamentTablerIcons\Enums\TablerIcon;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use JaOcero\RadioDeck\Forms\Components\RadioDeck;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Product Details')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Type de produits')
                            ->icon(TablerIcon::BinaryTree)
                            ->schema([
                                Grid::make(1)->schema([
                                    RadioDeck::make('type')
                                        ->options(ProductType::options())
                                        ->descriptions([

                                            ProductType::Standard->value => __('enum/product.standard_product_description'),
                                            ProductType::Variant->value => __('enum/product.variant_product_description'),
                                        ])
                                        ->icons([
                                            ProductType::Standard->value => 'heroicon-o-tag',
                                            ProductType::Variant->value => 'heroicon-o-swatch',
                                        ])
                                        ->alignment(Alignment::Start)
                                        ->columns(3)
                                        ->live()
                                        ->required(),
                                ]),
                            ]),
                        Tab::make('Informations Générales')
                            ->icon(TablerIcon::FileAnalytics)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label(__('forms.label.name'))
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($state, $set) {
                                                if ($state) {
                                                    $set('slug', Str::slug($state));
                                                }
                                            }),
                                        TextInput::make('slug')
                                            ->label(__('forms.label.slug'))
                                            ->placeholder('table-set')
                                            ->disabled()
                                            ->dehydrated()
                                            ->required()
                                            ->maxLength(255),
                                        Textarea::make('summary')
                                            ->label(__('forms.label.summary'))
                                            ->rows(4)
                                            ->columnSpanFull(),
                                        RichEditor::make('description')
                                            ->label(__('forms.label.description'))
                                            ->columnSpanFull(),

                                        Grid::make()
                                            ->schema([
                                                Toggle::make('is_visible')
                                                    ->label(__('forms.label.visible'))
                                                    ->helperText(__('pages/products.visible_help_text')),
                                                DateTimePicker::make('published_at')
                                                    ->label(__('forms.label.availability'))
                                                    ->native(false)
                                                    ->default(now())
                                                    ->minDate(now()->subHour())
                                                    ->helperText(__('pages/products.availability_description'))
                                                    ->required(),
                                            ]),
                                    ]),
                            ]),
                        Tab::make(__('pages/products.product_associations'))
                            ->icon(TablerIcon::GitBranch)
                            ->schema([
                                Grid::make(1)
                                    ->schema([
                                        Select::make('brand_id')
                                            ->label(__('forms.label.brand'))
                                            ->relationship(
                                                name: 'brand',
                                                titleAttribute: 'name',
                                                modifyQueryUsing: fn (Builder $query) => $query->where('is_enabled', true)
                                            )
                                            ->searchable()
                                            ->optionsLimit(10)
                                            ->preload(),
                                        SelectTree::make('categories')
                                            ->label(__('pages/categories.menu'))
                                            ->enableBranchNode()
                                            ->relationship(
                                                relationship: 'categories',
                                                titleAttribute: 'name',
                                                parentAttribute: 'parent_id',
                                                modifyQueryUsing: fn (Builder $query) => $query->where('is_enabled', true)
                                            )
                                            ->searchable()
                                            ->withCount(),
                                        Select::make('collections')
                                            ->label(__('pages/collections.menu'))
                                            ->relationship('collections', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->multiple()
                                            ->optionsLimit(10),
                                    ]),
                            ]),
                        Tab::make(__('words.media'))
                            ->icon(TablerIcon::ImageInPicture)
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('thumbnail')
                                    ->collection(config('media.storage.thumbnail_collection'))
                                    ->label(__('forms.label.thumbnail'))
                                    ->helperText(__('pages/products.thumbnail_helpText'))
                                    ->image()
                                    ->maxSize(config('media.max_size.thumbnail'))
                                    ->columnSpan(['lg' => 2]),
                                SpatieMediaLibraryFileUpload::make('images')
                                    ->collection(config('media.storage.collection_name'))
                                    ->label(__('words.images'))
                                    ->helperText(__('pages/products.images_helpText'))
                                    ->multiple()
                                    ->panelLayout('grid')
                                    ->maxSize(config('media.max_size.images'))
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Pricing')
                            ->icon(TablerIcon::CurrencyDollar)
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('price_amount')
                                            ->label(__('forms.label.price'))
                                            ->numeric()
                                            ->nullable()
                                            ->prefix('€'),
                                        TextInput::make('old_price_amount')
                                            ->label(__('forms.label.old_price'))
                                            ->numeric()
                                            ->nullable()
                                            ->prefix('€'),
                                        TextInput::make('cost_amount')
                                            ->label(__('forms.label.cost'))
                                            ->numeric()
                                            ->nullable()
                                            ->prefix('€'),
                                    ]),
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('security_stock')
                                            ->label(__('forms.label.security_stock'))
                                            ->numeric()
                                            ->default(0),
                                        TextInput::make('type')
                                            ->label(__('forms.label.type'))
                                            ->maxLength(255),
                                    ]),
                            ]),
                        Tab::make(__('pages/products.stock_inventory_heading'))
                            ->icon(TablerIcon::PackageExport)
                            ->schema([
                                TextEntry::make('stock')
                                    ->label(__('pages/products.stock_inventory_heading'))
                                    ->state(new HtmlString(Blade::render(<<<'BLADE'
                                    <p class="max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                                        {{ __('pages/products.stock_inventory_description', ['item' => __('pages/products.single')]) }}
                                    </p>
                                BLADE))),
                                Grid::make()
                                    ->schema([
                                        TextInput::make('sku')
                                            ->label(__('forms.label.sku'))
                                            ->unique(config('shopper.models.product'), 'sku')
                                            ->maxLength(255),
                                        TextInput::make('barcode')
                                            ->label(__('forms.label.barcode'))
                                            ->unique(config('shopper.models.product'), 'barcode')
                                            ->regex('/^[A-Za-z0-9\-]*$/')
                                            ->maxLength(255),
                                        // TextInput::make('quantity')
                                        //     ->label(__('forms.label.quantity'))
                                        //     ->numeric()
                                        //     ->rules(['integer', 'min:0']),
                                        TextInput::make('security_stock')
                                            ->label(__('forms.label.safety_stock'))
                                            ->helperText(__('pages/products.safety_security_help_text'))
                                            ->numeric()
                                            ->default(0)
                                            ->rules(['integer', 'min:0']),
                                    ])
                                    ->columns(),
                            ]),
                        Tab::make('Dimensions')
                            ->icon(TablerIcon::Dimensions)
                            ->schema([
                                Grid::make(4)
                                    ->schema([
                                        TextInput::make('weight_value')
                                            ->label(__('forms.label.weight'))
                                            ->numeric()
                                            ->nullable(),
                                        Select::make('weight_unit')
                                            ->label(__('forms.label.weight_unit'))
                                            ->options([
                                                'kg' => 'kg',
                                                'g' => 'g',
                                                'lb' => 'lb',
                                                'oz' => 'oz',
                                            ])
                                            ->default('kg'),
                                        TextInput::make('height_value')
                                            ->label(__('forms.label.height'))
                                            ->numeric()
                                            ->nullable(),
                                        Select::make('height_unit')
                                            ->label(__('forms.label.height_unit'))
                                            ->options([
                                                'cm' => 'cm',
                                                'm' => 'm',
                                                'in' => 'in',
                                                'ft' => 'ft',
                                            ])
                                            ->default('cm'),
                                    ]),
                                Grid::make(4)
                                    ->schema([
                                        TextInput::make('width_value')
                                            ->label(__('forms.label.width'))
                                            ->numeric()
                                            ->nullable(),
                                        Select::make('width_unit')
                                            ->label(__('forms.label.width_unit'))
                                            ->options([
                                                'cm' => 'cm',
                                                'm' => 'm',
                                                'in' => 'in',
                                                'ft' => 'ft',
                                            ])
                                            ->default('cm'),
                                        TextInput::make('depth_value')
                                            ->label(__('forms.label.depth'))
                                            ->numeric()
                                            ->nullable(),
                                        Select::make('depth_unit')
                                            ->label(__('forms.label.depth_unit'))
                                            ->options([
                                                'cm' => 'cm',
                                                'm' => 'm',
                                                'in' => 'in',
                                                'ft' => 'ft',
                                            ])
                                            ->default('cm'),
                                    ]),
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('volume_value')
                                            ->label(__('forms.label.volume'))
                                            ->numeric()
                                            ->nullable(),
                                        Select::make('volume_unit')
                                            ->label(__('forms.label.volume_unit'))
                                            ->options([
                                                'l' => 'L',
                                                'ml' => 'mL',
                                                'm3' => 'm³',
                                                'gal' => 'gal',
                                            ])
                                            ->default('l'),
                                    ]),
                            ]),
                        // Tab::make('Visibility & Settings')
                        //     ->schema([
                        //         Grid::make(2)
                        //             ->schema([
                        //                 Toggle::make('is_visible')
                        //                     ->label(__('forms.label.visibility'))
                        //                     ->default(false),
                        //                 Toggle::make('featured')
                        //                     ->label(__('forms.label.featured'))
                        //                     ->default(false),
                        //                 Toggle::make('allow_backorder')
                        //                     ->label(__('forms.label.back_order'))
                        //                     ->default(false),
                        //                 Toggle::make('requires_shipping')
                        //                     ->label(__('forms.label.requires_shipping'))
                        //                     ->default(false),
                        //             ]),
                        //         Grid::make()
                        //             ->schema([
                        //                 DateTimePicker::make('published_at')
                        //                     ->label(__('forms.label.published_at'))
                        //                     ->nullable(),
                        //             ]),
                        //     ]),
                        Tab::make('SEO')
                            ->icon(TablerIcon::Seo)
                            ->schema(
                                ProductSeoField::make()
                            ),

                    ]),
            ]);
    }
}
