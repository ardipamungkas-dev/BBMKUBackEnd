<?php

namespace App\Filament\Resources\Riwayats;

use App\Filament\Resources\Riwayats\Pages\CreateRiwayat;
use App\Filament\Resources\Riwayats\Pages\EditRiwayat;
use App\Filament\Resources\Riwayats\Pages\ListRiwayats;
use App\Filament\Resources\Riwayats\Schemas\RiwayatForm;
use App\Filament\Resources\Riwayats\Tables\RiwayatsTable;
use App\Models\Riwayat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RiwayatResource extends Resource
{
    protected static ?string $model = Riwayat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'y';

    public static function form(Schema $schema): Schema
    {
        return RiwayatForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RiwayatsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRiwayats::route('/'),
            'create' => CreateRiwayat::route('/create'),
            'edit' => EditRiwayat::route('/{record}/edit'),
        ];
    }
}
