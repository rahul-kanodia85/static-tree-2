<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\FamilyTree;
use App\Models\Member;
use App\Models\MemberView;
use App\Providers\APIServiceProvider;
use App\Transformers\MembersTransformer;
use Illuminate\Support\Facades\Auth;
use Spatie\Fractal\Fractal;

class FamilyMembersController extends Controller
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
        $members = Member::search()->paginate(APIServiceProvider::ItemsPerPage);

        $transformedMembers = Fractal::create($members->items(), new MembersTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($members, $transformedMembers);
    }

    /**
     * @param Member $familyMember
     * @return mixed
     */
    public function show($familyMember)
    {
        $familyMember = is_numeric($familyMember)
            ? Member::find($familyMember)
            : FamilyTree::where('path', $familyMember)->first()?->member;

        if (!$familyMember) {
            return $this->responder->respondNotFound();
        }

        if (request()->has('count_views') && request('count_views') == 1) {
            if ($familyMember->id != Auth::guard('api')->id())
                MemberView::create([
                    'member_id' => $familyMember->id,
                    'viewed_by' => Auth::guard('api')->id()
                ]);
        }

        $member = Fractal::create($familyMember, new MembersTransformer())
            ->parseIncludes(["social_media_accounts"])
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($member);
    }
}
