<?php

namespace App\Filament\Resources\PresensiManualResource\Pages;

use App\Filament\Resources\PresensiManualResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPresensiManuals extends ListRecords
{
    protected static string $resource = PresensiManualResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
