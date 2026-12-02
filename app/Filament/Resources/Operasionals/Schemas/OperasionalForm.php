<?php

namespace App\Filament\Resources\Operasionals\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OperasionalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('kendaraan_id')
                    ->relationship('kendaraan', 'id')
                    ->required(),
                TextInput::make('foto_kendaraan')
                    ->required(),
                TextInput::make('foto_stnk')
                    ->required(),
                DatePicker::make('tanggal_operasional')
                    ->required(),
                Textarea::make('tujuan')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('jarak_tempuh')
                    ->required()
                    ->numeric(),
            ]);
    }
}
