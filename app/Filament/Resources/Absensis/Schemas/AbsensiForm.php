<?php

namespace App\Filament\Resources\Absensis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class AbsensiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('uid')
                    ->required(),
                TextInput::make('nama')
                    ->required(),
                DatePicker::make('date')
                    ->required(),
                TimePicker::make('jam_masuk'),
                TimePicker::make('jam_pulang'),
                TextInput::make('status_masuk')
                    ->required()
                    ->default('alpha'),
                TextInput::make('status_pulang')
                    ->required()
                    ->default('alpha'),
                TextInput::make('keterangan'),
            ]);
    }
}
