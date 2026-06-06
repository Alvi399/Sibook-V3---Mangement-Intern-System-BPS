<?php

namespace App\Filament\Resources\UserRegisterResource\Pages;

use App\Filament\Resources\UserRegisterResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUserRegisters extends ListRecords
{
    protected static string $resource = UserRegisterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
