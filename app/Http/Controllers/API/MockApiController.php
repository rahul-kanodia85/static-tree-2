<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use Illuminate\Http\JsonResponse;

class MockApiController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * MockApiController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return JsonResponse
     */
    public function familyStatistics(): JsonResponse
    {
        return $this->responder->respond([
            'data' => [
                'total_members' => 3405,
                'alive' => [
                    'males' => 2000,
                    'females' => 2000,
                    'percentage_males' => 50,
                    'percentage_females' => 50,
                ],
                'deceased' => [
                    'males' => 2000,
                    'females' => 2000,
                    'percentage_males' => 50,
                    'percentage_females' => 50,
                ],
                'trends' => [
                    ['day' => 8, 'alive' => 1000, 'deceased' => 200],
                    ['day' => 9, 'alive' => 1500, 'deceased' => 400],
                    ['day' => 10, 'alive' => 3000, 'deceased' => 1000],
                ],
                'generations' => [
                    ['generation' => 'الأول', 'males' => 344, 'females' => 865],
                    ['generation' => 'الثاني', 'males' => 567, 'females' => 567],
                    ['generation' => 'الثالث', 'males' => 789, 'females' => 567],
                ],
                'popular_names' => [
                    'males' => [
                        ['name' => 'محمد', 'percentage' => 70],
                        ['name' => 'عبدالله', 'percentage' => 15],
                        ['name' => 'سليمان', 'percentage' => 10],
                        ['name' => 'صالح', 'percentage' => 5],
                    ],
                    'females' => [
                        ['name' => 'خديجة', 'percentage' => 70],
                        ['name' => 'فاطمة', 'percentage' => 10],
                        ['name' => 'جميلة', 'percentage' => 5],
                        ['name' => 'نوف', 'percentage' => 5],
                    ]
                ]
            ]
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function lineageAndMarriage(): JsonResponse
    {
        return $this->responder->respond([
            'data' => [
                'total_families' => 5,
                'lineage' => [
                    ['family' => 'عائلة آل صالح', 'count' => 30, 'percentage' => 30],
                    ['family' => 'عائلة الشويمي', 'count' => 20, 'percentage' => 25],
                    ['family' => 'عائلة اللهيب', 'count' => 11, 'percentage' => 25],
                    ['family' => 'عائلة الرشيد', 'count' => 5, 'percentage' => 15],
                    ['family' => 'عائلة العيسى', 'count' => 7, 'percentage' => 2],
                ],
                'marriages' => [
                    ['family' => 'الجمل', 'percentage' => 43],
                    ['family' => 'العيسى', 'percentage' => 22],
                    ['family' => 'آل صالح', 'percentage' => 15],
                    ['family' => 'العيسى', 'percentage' => 8],
                    ['family' => 'آل صالح', 'percentage' => 9],
                ]
            ]
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function citiesAndPopulation(): JsonResponse
    {
        return $this->responder->respond([
            'data' => [
                'cities_distribution' => [
                    ['city' => 'الرياض', 'males' => 900, 'females' => 750, 'percentage' => 50],
                    ['city' => 'الدوادمي', 'males' => 850, 'females' => 810, 'percentage' => 25],
                    ['city' => 'الدمام', 'males' => 700, 'females' => 700, 'percentage' => 10],
                    ['city' => 'مكة المكرمة', 'males' => 630, 'females' => 660, 'percentage' => 15],
                ],
                'population_pyramid' => [
                    ['age_range' => '60-70', 'males' => 60, 'females' => 70, 'males_percentage' => 80, 'females_percentage' => 70],
                    ['age_range' => '50-60', 'males' => 50, 'females' => 60, 'males_percentage' => 60, 'females_percentage' => 50],
                    ['age_range' => '40-50', 'males' => 40, 'females' => 50, 'males_percentage' => 40, 'females_percentage' => 30],
                    ['age_range' => '30-40', 'males' => 30, 'females' => 40, 'males_percentage' => 20, 'females_percentage' => 10],
                    ['age_range' => '20-30', 'males' => 20, 'females' => 30, 'males_percentage' => 10, 'females_percentage' => 5],
                ],
                'detailed_population' => [
                    ['age' => 'شهر : 3 شهور', 'males' => 20, 'females' => 30, 'total' => 50, 'percentage' => 5],
                    ['age' => '3 شهور : 9 شهور', 'males' => 20, 'females' => 30, 'total' => 50, 'percentage' => 5],
                    ['age' => 'سنة : 4 سنوات', 'males' => 20, 'females' => 30, 'total' => 50, 'percentage' => 5],
                    ['age' => '5 سنوات : 10 سنوات', 'males' => 20, 'females' => 30, 'total' => 50, 'percentage' => 5],
                ]
            ]
        ]);
    }
}
