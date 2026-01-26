<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->shop !== null;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, $record) {
                                if (! $record) {
                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                }
                            }),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Used in the product URL'),
                        Forms\Components\TextInput::make('category')
                            ->maxLength(255)
                            ->placeholder('e.g., Desserts, Beverages, Snacks'),
                        Forms\Components\Textarea::make('description')
                            ->rows(3)
                            ->maxLength(65535)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0)
                            ->step(0.01),
                        Forms\Components\FileUpload::make('images')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->maxFiles(5)
                            ->directory('products')
                            ->imageEditor()
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->required(),
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Public Product Link')
                    ->schema([
                        Forms\Components\Placeholder::make('product_url')
                            ->label('')
                            ->content(function ($record) {
                                if (! $record) {
                                    return 'Save the product to generate a public link';
                                }
                                $url = route('public.product', [
                                    'shop' => $record->shop->slug,
                                    'product' => $record->slug,
                                ]);

                                return new \Illuminate\Support\HtmlString(
                                    '<div class="space-y-2">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Share this link with customers to let them order this product directly:</p>
                                        <div class="flex gap-2 items-center">
                                            <input type="text" value="'.$url.'" readonly class="flex-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm text-sm font-mono" onclick="this.select()">
                                            <button type="button" 
                                                x-data="{ copied: false }"
                                                x-on:click="
                                                    navigator.clipboard.writeText(\''.$url.'\');
                                                    copied = true;
                                                    setTimeout(() => copied = false, 2000);
                                                " 
                                                class="px-4 py-2 bg-primary-600 dark:bg-primary-600 text-white rounded-lg hover:bg-primary-500 dark:hover:bg-primary-500 text-sm font-medium transition-colors whitespace-nowrap">
                                                <span x-show="!copied">Copy Link</span>
                                                <span x-show="copied" x-cloak>✓ Copied!</span>
                                            </button>
                                            <a href="'.$url.'" target="_blank" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 text-sm font-medium transition-colors">
                                                Open
                                            </a>
                                        </div>
                                    </div>'
                                );
                            }),
                    ])
                    ->visible(fn ($record) => $record !== null)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('images')
                    ->label('Image')
                    ->circular()
                    ->stacked()
                    ->limit(3)
                    ->limitedRemainingText(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('product_link')
                    ->label('Public Link')
                    ->formatStateUsing(fn ($record) => route('public.product', ['shop' => $record->shop->slug, 'product' => $record->slug]))
                    ->copyable()
                    ->copyMessage('Link copied!')
                    ->copyMessageDuration(1500)
                    ->icon('heroicon-o-link')
                    ->color('primary')
                    ->url(fn ($record) => route('public.product', ['shop' => $record->shop->slug, 'product' => $record->slug]))
                    ->openUrlInNewTab()
                    ->limit(30),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->trueLabel('Active products')
                    ->falseLabel('Inactive products')
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->check() && auth()->user()->shop) {
            $query->where('shop_id', auth()->user()->shop->id);
        }

        return $query;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
