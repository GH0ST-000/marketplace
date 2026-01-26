<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    protected static string $view = 'filament.widgets.welcome-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -2;

    public static function canView(): bool
    {
        return auth()->user()->shop !== null;
    }

    public function getShop()
    {
        return auth()->user()->shop;
    }
}
