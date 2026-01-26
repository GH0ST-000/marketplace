<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()->shop !== null;
    }

    protected function getStats(): array
    {
        $shop = auth()->user()->shop;

        $totalOrders = $shop->orders()->count();
        $newOrders = $shop->orders()->where('status', 'NEW')->count();
        $processingOrders = $shop->orders()->where('status', 'PROCESSING')->count();
        $sentOrders = $shop->orders()->where('status', 'SENT')->count();

        $totalProducts = $shop->products()->count();
        $activeProducts = $shop->products()->where('is_active', true)->count();

        $totalRevenue = $shop->orders()->sum('total_amount');
        $thisMonthRevenue = $shop->orders()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        return [
            Stat::make('Total Orders', $totalOrders)
                ->description($newOrders.' new orders')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),

            Stat::make('Total Products', $totalProducts)
                ->description($activeProducts.' active products')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),

            Stat::make('Total Revenue', '$'.number_format($totalRevenue, 2))
                ->description('$'.number_format($thisMonthRevenue, 2).' this month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('warning'),

            Stat::make('Processing Orders', $processingOrders)
                ->description($sentOrders.' sent orders')
                ->descriptionIcon('heroicon-m-truck')
                ->color('primary'),
        ];
    }
}
