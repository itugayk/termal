<?php

namespace App\Filament\Resources\WellnessPackageResource\Pages;

use App\Filament\Resources\WellnessPackageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWellnessPackage extends EditRecord
{
    protected static string $resource = WellnessPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
