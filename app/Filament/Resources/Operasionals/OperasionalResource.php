<?php

namespace App\Filament\Resources\Operasionals;

use App\Filament\Resources\Operasionals\Pages\CreateOperasional;
use App\Filament\Resources\Operasionals\Pages\EditOperasional;
use App\Filament\Resources\Operasionals\Pages\ListOperasionals;
use App\Filament\Resources\Operasionals\Schemas\OperasionalForm;
use App\Filament\Resources\Operasionals\Tables\OperasionalsTable;
use App\Models\Operasional;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OperasionalResource extends Resource
{
    protected static ?string $model = Operasional::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'gaskan';

    public static function form(Schema $schema): Schema
    {
        return OperasionalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OperasionalsTable::configure($table);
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
            'index' => ListOperasionals::route('/'),
            'create' => CreateOperasional::route('/create'),
            'edit' => EditOperasional::route('/{record}/edit'),
        ];
    }
}
