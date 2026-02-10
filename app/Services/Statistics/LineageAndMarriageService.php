<?php

namespace App\Services\Statistics;

use App\Models\Branch;
use App\Models\FamilyTree;
use Illuminate\Support\Facades\DB;

class LineageAndMarriageService
{
    /**
     * Get lineage and marriage statistics data
     *
     * @return array
     */
    public function getStatistics(): array
    {
        // Get total number of branches (families)
        $totalFamilies = Branch::count();

        // Get lineage statistics - count members by branch
        $lineageStats = FamilyTree::join('branches', 'family_trees.branch_id', '=', 'branches.id')
            ->select('branches.name as family', DB::raw('COUNT(*) as count'))
            ->groupBy('branches.id', 'branches.name')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Calculate total members for percentage calculation
        $totalMembers = FamilyTree::count();

        // Add percentage to lineage stats
        $lineage = $lineageStats->map(function ($item) use ($totalMembers) {
            return [
                'family' => $item->family,
                'count' => $item->count,
                'percentage' => $totalMembers > 0 ? round(($item->count / $totalMembers) * 100) : 0
            ];
        })->toArray();

        // For marriages, we'll analyze family_code field which might contain marriage information
        // This is an approximation as the actual marriage data structure might be different
        $marriageStats = FamilyTree::whereNotNull('family_code')
            ->select('family_code as family', DB::raw('COUNT(*) as count'))
            ->groupBy('family_code')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        $totalMarriages = $marriageStats->sum('count');

        // Add percentage to marriage stats
        $marriages = $marriageStats->map(function ($item) use ($totalMarriages) {
            return [
                'family' => $item->family,
                'percentage' => $totalMarriages > 0 ? round(($item->count / $totalMarriages) * 100) : 0
            ];
        })->toArray();

        return [
            'total_families' => $totalFamilies,
            'lineage' => $lineage,
            'marriages' => $marriages
        ];
    }
}
