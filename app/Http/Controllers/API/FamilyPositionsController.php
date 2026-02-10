<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\FamilyPosition;
use App\Models\Member;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\MembersFilters;
use App\Transformers\FamilyPositionsTransformer;
use App\Transformers\MembersTransformer;
use Spatie\Fractal\Fractal;

class FamilyPositionsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * FamilyPositionsController constructor.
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
        $notables = Member::where('is_notables', true)->get();
        $transformedAlbums['data']['notables'] = Fractal::create($notables, new MembersTransformer())->toArray();

        $positions = FamilyPosition::when(request()->search, function ($q, $search_keyword) {
            $q->whereHas("members", function ($members_q) use ($search_keyword) {
                $members_q->where("name", "like", "%$search_keyword%");
            });
        })->paginate(APIServiceProvider::ItemsPerPage);


        $transformedAlbums['data']['positions'] = Fractal::create($positions->items(), new FamilyPositionsTransformer())
            ->toArray();

        return $this->responder->respondWithPagination($positions, $transformedAlbums);
    }

    /**
     * @param FamilyPosition $family_position
     * @return mixed
     */
    public function show(FamilyPosition $family_position)
    {
        $familyMembersQuery = $family_position->members()
            ->filter(app(MembersFilters::class))
            ->paginate(APIServiceProvider::ItemsPerPage);

        $familyMembers = Fractal::create($familyMembersQuery->items(), new MembersTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($familyMembersQuery, $familyMembers);
    }
}
