<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\FamilyTree;
use App\Providers\APIServiceProvider;
use App\Transformers\FamilyTreeTransformer;
use Spatie\Fractal\Fractal;

class FamilyTreeController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * FamilyMembersController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return mixed
     */
    public function index()
    {
        $tree = FamilyTree::search()->paginate(APIServiceProvider::ItemsPerPage);

        $transformedTree['data']['items'] = Fractal::create($tree->items(), new FamilyTreeTransformer())->toArray();
        $transformedTree['data']['count'] = $tree->total();

        return $this->responder->respondWithPagination($tree, $transformedTree);
    }
}
