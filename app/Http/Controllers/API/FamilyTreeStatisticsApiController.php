<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Services\Statistics\FamilyStatisticsService;
use App\Services\Statistics\LineageAndMarriageService;
use App\Services\Statistics\CitiesAndPopulationService;
use Illuminate\Http\JsonResponse;

class FamilyTreeStatisticsApiController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * @var FamilyStatisticsService $familyStatisticsService
     */
    protected FamilyStatisticsService $familyStatisticsService;

    /**
     * @var LineageAndMarriageService $lineageAndMarriageService
     */
    protected LineageAndMarriageService $lineageAndMarriageService;

    /**
     * @var CitiesAndPopulationService $citiesAndPopulationService
     */
    protected CitiesAndPopulationService $citiesAndPopulationService;

    /**
     * MockApiController constructor.
     * @param ResponsesInterface $responder
     * @param FamilyStatisticsService $familyStatisticsService
     * @param LineageAndMarriageService $lineageAndMarriageService
     * @param CitiesAndPopulationService $citiesAndPopulationService
     */
    public function __construct(
        ResponsesInterface $responder,
        FamilyStatisticsService $familyStatisticsService,
        LineageAndMarriageService $lineageAndMarriageService,
        CitiesAndPopulationService $citiesAndPopulationService
    ) {
        $this->responder = $responder;
        $this->familyStatisticsService = $familyStatisticsService;
        $this->lineageAndMarriageService = $lineageAndMarriageService;
        $this->citiesAndPopulationService = $citiesAndPopulationService;
    }

    /**
     * Get family statistics based on real data
     * @return JsonResponse
     */
    public function familyStatistics(): JsonResponse
    {
        $statistics = $this->familyStatisticsService->getStatistics();

        return $this->responder->respond([
            'data' => $statistics
        ]);
    }

    /**
     * Get lineage and marriage statistics based on real data
     * @return JsonResponse
     */
    public function lineageAndMarriage(): JsonResponse
    {
        $statistics = $this->lineageAndMarriageService->getStatistics();

        return $this->responder->respond([
            'data' => $statistics
        ]);
    }

    /**
     * Get cities and population statistics based on real data
     * @return JsonResponse
     */
    public function citiesAndPopulation(): JsonResponse
    {
        $statistics = $this->citiesAndPopulationService->getStatistics();

        return $this->responder->respond([
            'data' => $statistics
        ]);
    }
}
