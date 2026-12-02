<?php

namespace App\Filament\Resources\Kendaraans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KendaraanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_kendaraan')
                    ->required(),
                TextInput::make('nama_kendaraan')
                    ->required(),
                Select::make('jenis_kendaraan')
                    ->options(['mobil' => 'Mobil', 'motor' => 'Motor'])
                    ->required(),
                TextInput::make('merek_kendaraan')
                    ->required(),
                TextInput::make('seri_model')
                    ->required(),
                TextInput::make('plat_nomor')
                    ->required(),
                TextInput::make('nomor_rangka')
                    ->required(),
                TextInput::make('tahun_perakitan')
                    ->required(),
            ]);
    }
}
