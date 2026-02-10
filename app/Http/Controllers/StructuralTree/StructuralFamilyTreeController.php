<?php

namespace App\Http\Controllers\StructuralTree;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class StructuralFamilyTreeController extends Controller
{
    /**
     * Show the tree view for a given family tree id.
     */
    public function treeView()
    {
        $totalCount = Person::count();
        $malesCount = Person::where('sex', 'male')->count();
        $femalesCount = Person::where('sex', 'female')->count();
        $settings = Setting::all()->map(fn($setting) => [$setting->key => $setting->value])
            ->flatMap(fn($values) => $values)
            ->toArray();
        $familyLogo = (json_decode($settings['family_logo'])[0] ?? null)
            ? Storage::disk('public')->url(last(json_decode($settings['family_logo'])))
            : null;

        return view('family-tree.design-tree-view', compact(['totalCount', 'malesCount', 'femalesCount', 'settings', 'familyLogo']));
    }


    /**
     * @return mixed
     */
    public function treeData()
    {
        $settings = Setting::all()->map(fn($setting) => [$setting->key => $setting->value])
            ->flatMap(fn($values) => $values)
            ->toArray();
        $familyLogo = (json_decode($settings['family_logo'])[0] ?? null)
            ? Storage::disk('public')->url(last(json_decode($settings['family_logo'])))
            : null;

        $jsonTree = Person::whereNotNull('parent_id')->orWhere('id', 1)->withCount('children')
            ->get()
            ->map(function ($tree) use ($familyLogo) {
                $randomImage = rand(1, 10);
                return [
                    'id' => $tree->id,
                    'parentId' => $tree->parent_id,
                    'name' => str_replace('بن', '', $tree->name),
                    'position' => "سنة الميلاد: {$tree->birth_year} - الأبناء: {$tree->children_count}",
                    "image" => $tree->image_path
                        ? Storage::disk('public')->url($tree->image_path)
                        : $familyLogo
                ];
            })->toArray();

        return response()->json($jsonTree);
    }
}
