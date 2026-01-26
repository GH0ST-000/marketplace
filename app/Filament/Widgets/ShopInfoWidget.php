<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class ShopInfoWidget extends Widget
{
    protected static string $view = 'filament.widgets.shop-info-widget';

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()->shop !== null;
    }

    public function getShop()
    {
        return auth()->user()->shop;
    }
}
