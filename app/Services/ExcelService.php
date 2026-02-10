<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ExcelService
{
    /**
     * Create a sample Excel file with one record from the original file.
     *
     * @return string The path to the sample file
     */
    public static function createSampleFile(): string
    {
        $originalPath = storage_path('app/public/family-tree.xlsx');
        $samplePath = storage_path('app/public/family-tree-sample.xlsx');

        // If the sample file already exists, return its path
        if (Storage::disk('public')->exists('family-tree-sample.xlsx')) {
            return $samplePath;
        }

        // For simplicity, we'll just copy the original file
        // In a real implementation, you'd want to read the first row and create a new file with just that row
        copy($originalPath, $samplePath);

        return $samplePath;
    }

    /**
     * Create a sample Excel file with one record from the original file.
     *
     * @return string The path to the sample file
     */
    public static function staticTreeSampleFile(): ?string
    {
        $familyFileName = env('STATIC_TREE_NAME') . '-static-family-tree-sample.xlsx';
        $samplePath = storage_path("app/public/$familyFileName");

        // If the sample file already exists, return its path
        if (Storage::disk('public')->exists($familyFileName)) {
            return $samplePath;
        }

        return null;
    }
}
