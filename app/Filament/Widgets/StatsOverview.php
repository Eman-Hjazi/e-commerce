<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $paid = Order::query()->where('payment_status', 'paid');
        $revenue = (float) (clone $paid)->sum('total');
        $today = (float) (clone $paid)->whereDate('created_at', today())->sum('total');
        $lowStock = Product::query()
            ->where('manage_stock', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->count();

        return [
            Stat::make('Total Revenue', Number::currency($revenue, 'USD'))
                ->description('Today: '.Number::currency($today, 'USD'))
                ->descriptionIcon(Heroicon::ArrowTrendingUp)
                ->color('success'),
            Stat::make('Total Orders', Order::count())
                ->description(Order::where('status', 'pending')->count().' pending')
                ->descriptionIcon(Heroicon::ShoppingCart)
                ->color('warning'),
            Stat::make('Total Customers', Customer::count())
                ->description(Customer::where('created_at', '>=', now()->startOfMonth())->count().' new this month')
                ->descriptionIcon(Heroicon::Users)
                ->color('info'),
            Stat::make('Low Stock Alert', $lowStock)
                ->description('Products running low or out of stock')
                ->descriptionIcon(Heroicon::ExclamationTriangle)
                ->color($lowStock > 0 ? 'danger' : 'success'),
        ];
    }
}
