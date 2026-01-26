<?php

namespace App\Filament\Pages;

use App\Models\Shop;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Str;

class ManageShop extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static string $view = 'filament.pages.manage-shop';

    protected static ?string $title = 'Shop Settings';

    protected static ?string $navigationLabel = 'Shop Settings';

    protected static ?int $navigationSort = 0;

    public ?array $data = [];

    public function mount(): void
    {
        $shop = auth()->user()->shop;
        $this->form->fill($shop->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug($state));
                            }),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(Shop::class, 'slug', ignoreRecord: true)
                            ->readOnly()
                            ->dehydrated()
                            ->helperText('Generated automatically from shop name'),
                        Forms\Components\FileUpload::make('logo')
                            ->image()
                            ->directory('shops/logos')
                            ->imageEditor()
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('cover_image')
                            ->label('Cover Image')
                            ->image()
                            ->directory('shops/covers')
                            ->imageEditor()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('business_hours')
                            ->label('Business Hours')
                            ->rows(3)
                            ->placeholder('Mon-Fri: 9:00 AM - 6:00 PM'."\n".'Sat: 10:00 AM - 4:00 PM'."\n".'Sun: Closed')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Contact Information')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('address')
                            ->rows(2)
                            ->maxLength(500),
                        Forms\Components\TextInput::make('city')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Social Media & Links')
                    ->schema([
                        Forms\Components\TextInput::make('instagram_handle')
                            ->label('Instagram Handle')
                            ->prefix('@')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('facebook')
                            ->label('Facebook URL')
                            ->url()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('WhatsApp Number')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('website')
                            ->label('Website URL')
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Public Shop Link')
                    ->schema([
                        Forms\Components\Placeholder::make('shop_url')
                            ->label('')
                            ->content(function () {
                                $shop = auth()->user()->shop;
                                $url = route('public.shop', $shop->slug);

                                return new \Illuminate\Support\HtmlString(
                                    '<div class="space-y-2">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Share this link with customers to showcase all your products:</p>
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
                    ->collapsible(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $shop = auth()->user()->shop;
        $shop->update($data);

        Notification::make()
            ->title('Shop settings saved successfully!')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('save')
                ->label('Save Changes')
                ->submit('save'),
        ];
    }
}
