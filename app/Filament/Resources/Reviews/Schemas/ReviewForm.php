<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Review')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->disabled(),

                        TextInput::make('email')
                            ->email()
                            ->maxLength(255)
                            ->disabled(),

                        TextInput::make('role')
                            ->label('Role / Membership')
                            ->maxLength(255)
                            ->disabled(),

                        Select::make('rating')
                            ->options([
                                1 => '1 Star',
                                2 => '2 Stars',
                                3 => '3 Stars',
                                4 => '4 Stars',
                                5 => '5 Stars',
                            ])
                            ->disabled(),

                        Textarea::make('review')
                            ->rows(5)
                            ->columnSpanFull()
                            ->disabled(),
                    ])
                    ->columns(2),

                Section::make('Moderation')
                    ->schema([
                        Radio::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->descriptions([
                                'pending' => 'Not yet reviewed — hidden from the site.',
                                'approved' => 'Visible in the testimonials section on the home page.',
                                'rejected' => 'Hidden from the site.',
                            ])
                            ->inline(false)
                            ->required(),
                    ]),
            ]);
    }
}
