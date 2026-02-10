<?php

namespace App\Http\Controllers\API;

use App\Enums\CategoryTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreNewsRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Category;
use App\Models\News;
use App\Providers\APIServiceProvider;
use App\Transformers\CategoriesTransformer;
use App\Transformers\CustomDataSerializer;
use App\Transformers\NewsTransformer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;

class NewsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * NewsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return mixed
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $news = News::search()->orderBy('id', 'DESC')->paginate(APIServiceProvider::ItemsPerPage);

        $transformedNews['data']['categories'] = Fractal::create(
            Category::type(CategoryTypes::NEWS)->get(), new CategoriesTransformer()
        )->toArray();

        $transformedNews['data']['news'] = Fractal::create($news->items(), new NewsTransformer())->toArray();

        return $this->responder->respondWithPagination($news, $transformedNews);
    }

    /**
     * @param News $news
     * @return JsonResponse
     */
    public function show(News $news): JsonResponse
    {
        $transformedNews = Fractal::create($news, new NewsTransformer)
            ->withResourceName('data')
            ->parseIncludes(['comments'])
            ->toArray();

        return $this->responder->respond($transformedNews);
    }

    /**
     * @param StoreNewsRequest $news
     * @return JsonResponse
     */
    public function store(StoreNewsRequest $request): JsonResponse
    {
        $news = News::create(
            ['release_date' => today()]
            +
            $request->except('images')
            +
            ['latitude' => $request->death_location_latitude, 'longitude' => $request->death_location_longitude]
        );

        $extraData = [];
        switch ($request->category_id) {
            case 1:
                $extraData = ['first_text' => $request->baby_name, 'second_text' => $request->father_name];
                break;
            case 2:
                $extraData = ['first_text' => $request->deceased_name];
                break;
            case 3:
                $extraData = ['first_text' => $request->groom_name, 'second_text' => $request->bride_name];
                break;
        }

        $news->translations()->sync(
            [1 => ['title' => $request->title_en, 'description' => $request->description_en] + $extraData],
            [2 => ['title' => $request->description_en, 'description' => $request->description_ar] + $extraData],
        );

        if ($request->has('images') && is_array($request->images)) {
            foreach ($request->images as $image)
                $news->images()->create(['image' => $image]);
        }

        return $this->responder->respond(['message' => __('aks.news-added')]);
    }
}
