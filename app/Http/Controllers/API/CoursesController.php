<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreCourseRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Course;
use App\Models\Member;
use App\Providers\APIServiceProvider;
use App\Transformers\CoursesTransformer;
use App\Transformers\CustomDataSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\Fractal\Fractal;

class CoursesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected $responder;

    /**
     * CoursesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $courses = Auth::guard('api')->user()->courses()->paginate(APIServiceProvider::ItemsPerPage);

        $transformedCourses = Fractal::create(
            $courses->items(),
            new CoursesTransformer(),
            CustomDataSerializer::class
        )->withResourceName('data')->toArray();

        return $this->responder->respondWithPagination($courses, $transformedCourses);
    }

    /**
     * @param StoreCourseRequest $request
     * @return JsonResponse
     */
    public function store(StoreCourseRequest $request): JsonResponse
    {
        /* @var Member $member */
        $member = Auth::guard('api')->user();

        if ($request->image) {
            $member->courses()->create($request->only('image'));
        }
        $member->update($request->only("linked_in"));

        return $this->responder->respond(['message' => 'تم إضافة الشهادة بنجاح!']);
    }

    /**
     * @param Course $course
     * @return JsonResponse
     */
    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return $this->responder->respond(['message' => 'تم حذف الشهادة بنجاح!']);
    }
}
