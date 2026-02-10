<?php

namespace App\Filament\Resources\AlbumCommentResource\Pages;

use App\Filament\Resources\AlbumCommentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAlbumComments extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = AlbumCommentResource::class;

    /**
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
