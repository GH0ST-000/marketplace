<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class SetupShopWidget extends Widget
{
    protected static string $view = 'filament.widgets.setup-shop-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -3;

    public static function canView(): bool
    {
        return auth()->user()->shop === null;
    }
}
