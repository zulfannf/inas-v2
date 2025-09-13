<?php

namespace App\Filament\Resources\Absensis;

use App\Filament\Resources\Absensis\Pages\CreateAbsensi;
use App\Filament\Resources\Absensis\Pages\EditAbsensi;
use App\Filament\Resources\Absensis\Pages\ListAbsensis;
use App\Filament\Resources\Absensis\Schemas\AbsensiForm;
use App\Filament\Resources\Absensis\Tables\AbsensisTable;
use App\Models\Absensi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AbsensiResource extends Resource
{
    protected static ?string $model = Absensi::class;
    protected static ?string $navigationLabel = 'Data Presensi';
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('uid')
                    ->label('UID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d/m/Y'),

                // Kolom jam & status
                Tables\Columns\Layout\Split::make([
                    Tables\Columns\IconColumn::make('status_masuk')
                        ->label('07:00 - 09:00')
                        ->boolean()
                        ->trueIcon('heroicon-o-check-circle')
                        ->falseIcon('heroicon-o-x-circle')
                        ->colors([
                            'success' => fn($state) => $state === 'hadir',
                            'danger' => fn($state) => $state === 'alpha',
                            'warning' => fn($state) => $state === 'telat',
                        ]),
                    Tables\Columns\IconColumn::make('status_pulang')
                        ->label('15:00 - 16:00')
                        ->boolean()
                        ->trueIcon('heroicon-o-check-circle')
                        ->falseIcon('heroicon-o-x-circle')
                        ->colors([
                            'success' => fn($state) => $state === 'hadir',
                            'danger' => fn($state) => $state === 'alpha',
                            'warning' => fn($state) => $state === 'telat',
                        ]),
                ]),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->editable(), // Bisa diedit langsung oleh admin
            ])
            ->filters([])
            ->defaultPaginationPageOption(10) // tampilkan 10 data
            ->actions([
                Tables\Actions\EditAction::make(), // tombol edit
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function form(\Filament\Forms\Form $form): \Filament\Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('uid')
                    ->disabled(),
                Forms\Components\TextInput::make('nama')
                    ->disabled(),
                Forms\Components\DatePicker::make('date'),
                Forms\Components\Select::make('status_masuk')
                    ->options([
                        'hadir' => 'Hadir',
                        'telat' => 'Telat',
                        'alpha' => 'Tidak Hadir',
                    ]),
                Forms\Components\Select::make('status_pulang')
                    ->options([
                        'hadir' => 'Hadir',
                        'telat' => 'Telat',
                        'alpha' => 'Tidak Hadir',
                    ]),
                Forms\Components\TextInput::make('keterangan')
                    ->label('Keterangan'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAbsensis::route('/'),
            'create' => CreateAbsensi::route('/create'),
            'edit' => EditAbsensi::route('/{record}/edit'),
        ];
    }
}
