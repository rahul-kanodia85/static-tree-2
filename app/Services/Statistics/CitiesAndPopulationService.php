<?php

namespace App\Services\Statistics;

use App\Models\FamilyTree;
use Illuminate\Support\Facades\DB;

class CitiesAndPopulationService
{
    /**
     * @var StatisticsHelperService
     */
    protected StatisticsHelperService $helperService;

    /**
     * CitiesAndPopulationService constructor.
     *
     * @param StatisticsHelperService $helperService
     */
    public function __construct(StatisticsHelperService $helperService)
    {
        $this->helperService = $helperService;
    }

    /**
     * Get cities and population statistics data
     *
     * @return array
     */
    public function getStatistics(): array
    {
        // Get cities distribution statistics
        $citiesDistribution = FamilyTree::join('cities', 'family_trees.city_id', '=', 'cities.id')
            ->select(
                'cities.name as city',
                DB::raw('SUM(CASE WHEN family_trees.gender = 1 THEN 1 ELSE 0 END) as males'),
                DB::raw('SUM(CASE WHEN family_trees.gender = 2 THEN 1 ELSE 0 END) as females')
            )
            ->groupBy('cities.id', 'cities.name')
            ->orderByRaw('(SUM(CASE WHEN family_trees.gender = 1 THEN 1 ELSE 0 END) + SUM(CASE WHEN family_trees.gender = 2 THEN 1 ELSE 0 END)) DESC')
            ->limit(4)
            ->get();

        // Calculate total members for percentage calculation
        $totalMembers = FamilyTree::count();

        // Add percentage to cities distribution
        $citiesDistributionWithPercentage = $citiesDistribution->map(function ($item) use ($totalMembers) {
            $cityTotal = $item->males + $item->females;
            return [
                'city' => $item->city,
                'males' => $item->males,
                'females' => $item->females,
                'percentage' => $totalMembers > 0 ? round(($cityTotal / $totalMembers) * 100) : 0
            ];
        })->toArray();

        // Get population pyramid by age ranges
        $currentYear = now()->year;
        $populationPyramid = [
            ['age_range' => '90-100', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
            ['age_range' => '80-90', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
            ['age_range' => '70-80', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
            ['age_range' => '60-70', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
            ['age_range' => '50-60', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
            ['age_range' => '40-50', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
            ['age_range' => '30-40', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
            ['age_range' => '20-30', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
            ['age_range' => '10-20', 'males' => 0, 'females' => 0, 'males_percentage' => 0, 'females_percentage' => 0],
        ];

        // Calculate age based on birth_year
        $ageRanges = [
            ['min' => $currentYear - 100, 'max' => $currentYear - 90, 'index' => 0],
            ['min' => $currentYear - 90, 'max' => $currentYear - 80, 'index' => 1],
            ['min' => $currentYear - 80, 'max' => $currentYear - 70, 'index' => 2],
            ['min' => $currentYear - 70, 'max' => $currentYear - 60, 'index' => 3],
            ['min' => $currentYear - 60, 'max' => $currentYear - 50, 'index' => 4],
            ['min' => $currentYear - 50, 'max' => $currentYear - 40, 'index' => 5],
            ['min' => $currentYear - 40, 'max' => $currentYear - 30, 'index' => 6],
            ['min' => $currentYear - 30, 'max' => $currentYear - 20, 'index' => 7],
            ['min' => $currentYear - 20, 'max' => $currentYear - 10, 'index' => 8],
        ];

        foreach ($ageRanges as $range) {
            $maleCount = FamilyTree::where('gender', 1)
                ->whereBetween('birth_year', [$range['min'], $range['max']])
                ->count();

            $femaleCount = FamilyTree::where('gender', 2)
                ->whereBetween('birth_year', [$range['min'], $range['max']])
                ->count();

            $populationPyramid[$range['index']]['males'] = $maleCount;
            $populationPyramid[$range['index']]['females'] = $femaleCount;
        }

        // Calculate percentages for population pyramid
        $maxMales = max(array_column($populationPyramid, 'males'));
        $maxFemales = max(array_column($populationPyramid, 'females'));

        foreach ($populationPyramid as &$item) {
            $item['males_percentage'] = $maxMales > 0 ? round(($item['males'] / $maxMales) * 100) : 0;
            $item['females_percentage'] = $maxFemales > 0 ? round(($item['females'] / $maxFemales) * 100) : 0;
        }

        // Get detailed population by age groups
        $detailedPopulation = [
            ['age' => $this->helperService->formatAgeRange(10, 20), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
            ['age' => $this->helperService->formatAgeRange(20, 30), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
            ['age' => $this->helperService->formatAgeRange(30, 40), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
            ['age' => $this->helperService->formatAgeRange(40, 50), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
            ['age' => $this->helperService->formatAgeRange(50, 60), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
            ['age' => $this->helperService->formatAgeRange(60, 70), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
            ['age' => $this->helperService->formatAgeRange(70, 80), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
            ['age' => $this->helperService->formatAgeRange(80, 90), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
            ['age' => $this->helperService->formatAgeRange(90, 100), 'males' => 0, 'females' => 0, 'total' => 0, 'percentage' => 0],
        ];

        // Calculate detailed population based on birth_date
        // For this example, we'll use birth_year as an approximation
        $currentYear = now()->year;
        $detailedAgeRanges = [
            ['min' => $currentYear - 20, 'max' => $currentYear - 10, 'index' => 0], // 10-20
            ['min' => $currentYear - 30, 'max' => $currentYear - 20, 'index' => 1], // 20-30
            ['min' => $currentYear - 40, 'max' => $currentYear - 30, 'index' => 2], // 30-40
            ['min' => $currentYear - 50, 'max' => $currentYear - 40, 'index' => 3], // 40-50
            ['min' => $currentYear - 60, 'max' => $currentYear - 50, 'index' => 4], // 50-60
            ['min' => $currentYear - 70, 'max' => $currentYear - 60, 'index' => 5], // 60-70
            ['min' => $currentYear - 80, 'max' => $currentYear - 70, 'index' => 6], // 70-80
            ['min' => $currentYear - 90, 'max' => $currentYear - 80, 'index' => 7], // 80-90
            ['min' => $currentYear - 100, 'max' => $currentYear - 90, 'index' => 8], // 90-100
        ];

        foreach ($detailedAgeRanges as $range) {
            $maleCount = FamilyTree::where('gender', 1)
                ->whereBetween('birth_year', [$range['min'], $range['max']])
                ->count();

            $femaleCount = FamilyTree::where('gender', 2)
                ->whereBetween('birth_year', [$range['min'], $range['max']])
                ->count();

            $detailedPopulation[$range['index']]['males'] = $maleCount;
            $detailedPopulation[$range['index']]['females'] = $femaleCount;
            $detailedPopulation[$range['index']]['total'] = $maleCount + $femaleCount;
        }

        // Calculate percentages for detailed population
        $totalDetailedPopulation = array_sum(array_column($detailedPopulation, 'total'));
        foreach ($detailedPopulation as &$item) {
            $item['percentage'] = $totalDetailedPopulation > 0 ? round(($item['total'] / $totalDetailedPopulation) * 100) : 0;
        }

        return [
            'cities_distribution' => $citiesDistributionWithPercentage,
            'population_pyramid' => $populationPyramid,
            'detailed_population' => $detailedPopulation
        ];
    }
}
