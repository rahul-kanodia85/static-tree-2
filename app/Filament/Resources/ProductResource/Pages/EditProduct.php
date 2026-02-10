<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Media;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditProduct extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = ProductResource::class;

    /**
     * @var array
     */
    protected $formMediaData = [];

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $product = $this->record;
        
        // Load existing media - format for Repeater
        // Filament Repeater needs the data in a specific format
        $media = $product->media()->get();
        $data['media'] = $media->map(function ($item) {
            return [
                'attachment' => $item->attachment,
            ];
        })->toArray();

        return $data;
    }

    /**
     * @param array $data
     * @return array
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Store media data for afterSave - Filament might remove it from $data
        $this->formMediaData = $data['media'] ?? [];
        // Don't save media directly to the model - we'll handle it in afterSave
        unset($data['media']);
        return $data;
    }

    /**
     * @return void
     */
    protected function afterSave(): void
    {
        // Get current media from database
        $existingMedia = $this->record->media()->get();
        $existingPaths = $existingMedia->pluck('attachment')->toArray();
        
        // Get media from form data (use stored data from mutateFormDataBeforeSave)
        $mediaData = $this->formMediaData ?? $this->data['media'] ?? [];
        $formPaths = [];
        
        // Extract file paths from form data
        if (is_array($mediaData)) {
            foreach ($mediaData as $mediaItem) {
                if (isset($mediaItem['attachment']) && $mediaItem['attachment']) {
                    $filePath = $mediaItem['attachment'];
                    
                    // Handle both array and string formats
                    if (is_array($filePath)) {
                        $filePath = $filePath[0] ?? null;
                    }
                    
                    if ($filePath && is_string($filePath)) {
                        // Normalize path (remove leading slash if present)
                        $filePath = ltrim($filePath, '/');
                        $formPaths[] = $filePath;
                    }
                }
            }
        }
        
        // Normalize existing paths for comparison
        $existingPaths = array_map(function($path) {
            return ltrim($path, '/');
        }, $existingPaths);
        
        // Delete media that was removed (exists in DB but not in form)
        $pathsToDelete = array_diff($existingPaths, $formPaths);
        if (!empty($pathsToDelete)) {
            // Also check for paths with leading slash
            $allPathsToDelete = array_merge(
                $pathsToDelete,
                array_map(function($path) {
                    return '/' . ltrim($path, '/');
                }, $pathsToDelete)
            );
            
            $this->record->media()
                ->whereIn('attachment', $allPathsToDelete)
                ->get()
                ->each(function ($media) {
                    if ($media->attachment) {
                        Storage::disk('public')->delete($media->attachment);
                    }
                    $media->delete();
                });
        }
        
        // Add new media (paths that don't exist in database)
        $pathsToAdd = array_diff($formPaths, $existingPaths);
        foreach ($pathsToAdd as $filePath) {
            if ($filePath && is_string($filePath)) {
                Media::create([
                    'mediable_id' => $this->record->id,
                    'mediable_type' => Product::class,
                    'attachment' => $filePath,
                    'attachment_type' => 'image',
                ]);
            }
        }
    }

    /**
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

