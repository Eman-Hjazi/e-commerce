<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
				Section::make('Moderation')
				->schema([
					Toggle::make('is_approved')
					->label('Approve Review')
					->helperText('Approved reviews will be visible on product page')
					->required(),
				]),

            ]);
    }
}
