<?php

namespace App\Filament\Resources\Riwayats\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RiwayatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->default(null),
                TextInput::make('file_struk')
                    ->required(),
                Select::make('jenis_bbm')
                    ->options(['premium' => 'Premium', 'pertalite' => 'Pertalite', 'pertamax' => 'Pertamax'])
                    ->required(),
                TextInput::make('jumlah_liter')
                    ->required()
                    ->numeric(),
                TextInput::make('harga_perliter')
                    ->required()
                    ->numeric(),
                TextInput::make('harga_total')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('tanggal_upload_struk')
                    ->required(),
                TextInput::make('operasional_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
