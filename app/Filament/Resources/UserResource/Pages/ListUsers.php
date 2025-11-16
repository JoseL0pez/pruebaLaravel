<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use AymanAlhattami\FilamentPageWithSidebar\Traits\HasPageSidebar;

class ListUsers extends ListRecords
{
    use HasPageSidebar;

    protected static string $resource = UserResource::class;

    public $record;

    public function mount($record = null): void
    {
        parent::mount($record);
        $this->record = $record; // Inicializa la propiedad $record
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
