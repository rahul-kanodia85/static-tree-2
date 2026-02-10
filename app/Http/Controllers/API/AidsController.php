<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreAidRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Aid;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\AidsFilters;
use App\Transformers\AidTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\Fractal\Fractal;

class AidsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * AidsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return mixed
     */
    public function index(AidsFilters $aidsFilters)
    {
        $aids = Aid::where("member_id", Auth::guard('api')->id())
            ->notDeletedByUser()
            ->filter($aidsFilters)
            ->latest()
            ->paginate(APIServiceProvider::ItemsPerPage);

        $transformedFamilyMembers = Fractal::create($aids->items(), new AidTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($aids, $transformedFamilyMembers);
    }

    /**
     * @param Aid $aid
     * @return mixed
     */
    public function show(Aid $aid)
    {
        $aid = Fractal::create($aid, new AidTransformer())
            ->parseIncludes(["uploaded_attachments_titles", "attachments", "recommenders", "comments"])
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($aid);
    }

    /**
     * @param StoreAidRequest $request
     * @return JsonResponse
     */
    public function store(StoreAidRequest $request)
    {
        $aid = $request->user()->aids()->create($request->only([
                "city_id",
                "category_id",
                "name",
                "phone",
                "national_id",
                "age",
                "house_status",
                "rent_value",
                "social_status",
                "is_employee",
                "is_father_live",
                "is_mother_live",
                "has_insurance",
                "insurance_value",
                "has_citizen_account",
                "citizen_account_value",
                "reason"
            ]) + [
                "num_boys" => $request->num_boys ?? 0,
                "num_girls" => $request->num_girls ?? 0,
            ]);
        if ($request->attachments) {
            $aid->attachments()->createMany(
                collect($request->attachments)
                    ->map(fn($attachment) => ['attachment' => $attachment, "attachment_type" => $attachment->extension()])
            );
        }
        if ($recommenders = $request->recommenders) {
            $aid->recommenders()->createMany($recommenders);
        }


        return $this->responder->respond(['message' => 'لقد تم اضافه طلب المساعدة بنجاح!']);
    }

    /**
     * @param Aid $aid
     * @return mixed
     */
    public function destroy(Aid $aid)
    {
        request()->user()->aids()->where("id", $aid->id)->update(["deleted_by_user_at" => now()]);

        return $this->responder->respond(['message' => 'لقد تم حذف بنجاح!']);
    }
}
