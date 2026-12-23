<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrders extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->with('customer')->latest()->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('order_number')
                    ->weight('bold')
                    ->url(fn (Order $record) => OrderResource::getUrl('edit', ['record' => $record])),
                TextColumn::make('customer.name'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'delivered' => 'success',
                        'shipped', 'processing' => 'info',
                        'cancelled' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('total')->money('USD'),
                TextColumn::make('created_at')->label('Ordered')->since(),
            ]);
    }
}
