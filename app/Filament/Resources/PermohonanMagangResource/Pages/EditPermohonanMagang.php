<?php

namespace App\Filament\Resources\PermohonanMagangResource\Pages;

use App\Filament\Resources\PermohonanMagangResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPermohonanMagang extends EditRecord
{
    protected static string $resource = PermohonanMagangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
