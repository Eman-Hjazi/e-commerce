<?php

namespace App\Filament\Resources\Coupons\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CouponsTable
{
	public static function configure(Table $table): Table
	{
		return $table
			->columns([
				TextColumn::make('code')
					->sortable()
					->searchable()
					->copyable()
					->weight('bold'),
				TextColumn::make('type')
					->colors([
						'fixed' => 'success',
						'precentage' => 'ifo',
					])
					->badge(),
				TextColumn::make('value')
					->label('Discount')
					->formatStateUsing(fn($record) => $record->type === 'percentage' ? $record->value . '%' : '$' . number_format($record->value, 2))
					->weight('bold')
					->sortable(),
				TextColumn::make('minimum_order_value')
					->label('Min. Orders')
					->money('USD')
					->sortable(),
				TextColumn::make('usage_limit')
					->toggleable()
					->counts('usages')
					->label('Used')
					->color('warning')
					->sortable(),

				TextColumn::make('starts_at')
					->label('Active Now')
					->dateTime()
					->sortable(),
				TextColumn::make('expires_at')
					->dateTime()
					->sortable()
					->color(fn($state) => $state && $state->isPast() ? 'danger' : 'gray'),
				IconColumn::make('is_active')
					->boolean(),
				TextColumn::make('created_at')
					->dateTime()
					->sortable()
					->toggleable(isToggledHiddenByDefault: true),
				TextColumn::make('updated_at')
					->dateTime()
					->sortable()
					->toggleable(isToggledHiddenByDefault: true),
			])->defaultSort('created_at','desc')
			->filters([
				SelectFilter::make('type')
					->native(false)
					->options(['fixed' => 'Fixed', 'percentage' => 'Percentage']),
				TernaryFilter::make('is_active')
					->label('Status')
					->boolean()
					->trueLabel('Active')
					->falseLabel('Inactive only')
					->native(false)
			])
			->recordActions([
				EditAction::make(),
			])
			->toolbarActions([
				BulkActionGroup::make([
					DeleteBulkAction::make(),
				]),
			]);
	}
}
