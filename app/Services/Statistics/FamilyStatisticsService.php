<?php

namespace App\Services\Statistics;

use App\Models\FamilyTree;
use Illuminate\Support\Facades\DB;

class FamilyStatisticsService
{
    /**
     * Get family statistics data
     *
     * @return array
     */
    public function getStatistics(): array
    {
        // Get total members count
        $totalMembers = FamilyTree::count();

        // Get alive members statistics
        $aliveStats = FamilyTree::where('is_live', true)
            ->selectRaw('gender, count(*) as count')
            ->groupBy('gender')
            ->get()
            ->mapWithKeys(function ($item) {
                $gender = $item->gender == 1 ? 'males' : 'females';
                return [$gender => $item->count];
            })
            ->toArray();

        // Set default values if no data
        $aliveMales = $aliveStats['males'] ?? 0;
        $aliveFemales = $aliveStats['females'] ?? 0;
        $aliveTotal = $aliveMales + $aliveFemales;

        // Calculate percentages
        $alivePercentageMales = $aliveTotal > 0 ? round(($aliveMales / $aliveTotal) * 100) : 0;
        $alivePercentageFemales = $aliveTotal > 0 ? round(($aliveFemales / $aliveTotal) * 100) : 0;

        // Get deceased members statistics
        $deceasedStats = FamilyTree::where('is_live', false)
            ->selectRaw('gender, count(*) as count')
            ->groupBy('gender')
            ->get()
            ->mapWithKeys(function ($item) {
                $gender = $item->gender == 1 ? 'males' : 'females';
                return [$gender => $item->count];
            })
            ->toArray();

        // Set default values if no data
        $deceasedMales = $deceasedStats['males'] ?? 0;
        $deceasedFemales = $deceasedStats['females'] ?? 0;
        $deceasedTotal = $deceasedMales + $deceasedFemales;

        // Calculate percentages
        $deceasedPercentageMales = $deceasedTotal > 0 ? round(($deceasedMales / $deceasedTotal) * 100) : 0;
        $deceasedPercentageFemales = $deceasedTotal > 0 ? round(($deceasedFemales / $deceasedTotal) * 100) : 0;

        // Get trends data (last 3 days)
        $trends = [];
        for ($i = 2; $i >= 0; $i--) {
            $day = now()->subDays($i)->day;
            $aliveCount = FamilyTree::where('is_live', true)
                ->whereDate('created_at', '<=', now()->subDays($i))
                ->count();
            $deceasedCount = FamilyTree::where('is_live', false)
                ->whereDate('created_at', '<=', now()->subDays($i))
                ->count();

            $trends[] = [
                'day' => $day,
                'alive' => $aliveCount,
                'deceased' => $deceasedCount
            ];
        }

        // Get generations statistics
        $generationsStats = FamilyTree::join('generations', 'family_trees.generation_id', '=', 'generations.id')
            ->selectRaw('generations.name as generation,
                         SUM(CASE WHEN family_trees.gender = 1 THEN 1 ELSE 0 END) as males,
                         SUM(CASE WHEN family_trees.gender = 2 THEN 1 ELSE 0 END) as females')
            ->groupBy('generations.id', 'generations.name')
            ->orderBy('generations.id')
            ->get()
            ->toArray();

        // Get popular names
        $malePopularNames = FamilyTree::where('gender', 1)
            ->selectRaw('name, COUNT(*) as count')
            ->groupBy('name')
            ->orderByDesc('count')
            ->limit(4)
            ->get();

        $femalePopularNames = FamilyTree::where('gender', 2)
            ->selectRaw('name, COUNT(*) as count')
            ->groupBy('name')
            ->orderByDesc('count')
            ->limit(4)
            ->get();

        // Calculate percentages for popular names
        $totalMales = FamilyTree::where('gender', 1)->count();
        $totalFemales = FamilyTree::where('gender', 2)->count();

        $malePopularNamesWithPercentage = $malePopularNames->map(function ($item) use ($totalMales) {
            return [
                'name' => $item->name,
                'percentage' => $totalMales > 0 ? round(($item->count / $totalMales) * 100) : 0
            ];
        })->toArray();

        $femalePopularNamesWithPercentage = $femalePopularNames->map(function ($item) use ($totalFemales) {
            return [
                'name' => $item->name,
                'percentage' => $totalFemales > 0 ? round(($item->count / $totalFemales) * 100) : 0
            ];
        })->toArray();

        return [
            'total_members' => $totalMembers,
            'alive' => [
                'males' => $aliveMales,
                'females' => $aliveFemales,
                'percentage_males' => $alivePercentageMales,
                'percentage_females' => $alivePercentageFemales,
            ],
            'deceased' => [
                'males' => $deceasedMales,
                'females' => $deceasedFemales,
                'percentage_males' => $deceasedPercentageMales,
                'percentage_females' => $deceasedPercentageFemales,
            ],
            'trends' => $trends,
            'generations' => $generationsStats,
            'popular_names' => [
                'males' => $malePopularNamesWithPercentage,
                'females' => $femalePopularNamesWithPercentage
            ]
        ];
    }
}
