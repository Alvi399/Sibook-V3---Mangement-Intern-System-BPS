<?php

namespace App\Filament\Resources\PresensiManualResource\Pages;

use App\Filament\Resources\PresensiManualResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPresensiManual extends EditRecord
{
    protected static string $resource = PresensiManualResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
