<?php

namespace App\Filament\Resources\UserRegisterResource\Pages;

use App\Filament\Resources\UserRegisterResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUserRegister extends CreateRecord
{
    protected static string $resource = UserRegisterResource::class;
}
