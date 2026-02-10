<?php

use App\Http\Controllers\StructuralTree\StructuralFamilyTreeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('privacy-and-policy', fn() => view('policy'));

Route::get('structural-tree-data', [StructuralFamilyTreeController::class, 'treeData'])->name('family-tree.tree-data');
Route::get('structural-tree', [StructuralFamilyTreeController::class, 'treeView'])->name('family-tree.tree-view');
