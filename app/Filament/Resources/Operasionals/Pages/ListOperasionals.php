<?php

namespace App\Filament\Resources\Operasionals\Pages;

use App\Filament\Resources\Operasionals\OperasionalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOperasionals extends ListRecords
{
    protected static string $resource = OperasionalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
