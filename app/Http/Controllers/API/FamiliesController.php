<?php

namespace App\Http\Controllers\API;

use App\Enums\MemberGender;
use App\Enums\MaritalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\AddChildRequest;
use App\Http\Requests\API\AddWifeRequest;
use App\Http\Requests\API\UpdateWifeRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Child;
use App\Models\ChildHusband;
use App\Models\ChildWife;
use App\Models\Member;
use App\Models\Wife;
use App\Transformers\WifeTransformer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Fractal\Fractal;

class FamiliesController extends Controller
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
     * @param Member $member
     */
    public function listWives()
    {
        $transformedWives = Fractal::create(
            Auth::guard('api')->user()->wives()->approved()->get() ?? [],
            new WifeTransformer()
        )->withResourceName('data')->toArray();

        return $this->responder->respond($transformedWives);
    }


    /**
     * @param AddWifeRequest
     */
    public function addWife(AddWifeRequest $request)
    {
        $request->user()->wives()->create($request->only(["full_name", "wife_member_id", "family_name"]));

        return $this->responder->respond(['message' => 'لقد تم اضافه الزوجة بنجاح!']);
    }

    /**
     * @param AddWifeRequest
     */
    public function updateWife(Wife $wife, UpdateWifeRequest $request)
    {
        if (!$request->user()->wives->contains('id', $wife->id))
            return $this->responder->respondAuthorizationError();

        $wife->update($request->only(["marital_status", "marriage_date"]));

        return $this->responder->respond(['message' => 'لقد تم تحديث الزوجة بنجاح!']);
    }

    /**
     * @param AddWifeRequest
     */
    public function deleteWife(Wife $wife)
    {
        if (!Auth::guard('api')->user()->wives->contains('id', $wife->id))
            return $this->responder->respondAuthorizationError();

        $wife->delete();

        return $this->responder->respond(['message' => 'لقد تم حذف الزوجة بنجاح!']);
    }

    /**
     * @param AddWifeRequest
     */
    public function addChild(AddChildRequest $request)
    {
        DB::beginTransaction();

        $member = $request->user();
        $data = $request->only(["gender", "marital_status", "birth_date"]) + ["name" => ($request->name . ' ' . $member->name)];

        if ($request->gender == MemberGender::MALE->value) {
            $child = $member->boyChildren()->create($data);
            if ($request->marital_status == MaritalStatus::MARRIED->value) {
                ChildWife::create([
                    "name" => $request->partner_name,
                    "member_id" => $member->id,
                    "wife_member_id" => $request->partner_member_id,
                    "child_id" => $child->id,
                ]);
            }
        } elseif ($request->gender == MemberGender::FEMALE->value) {
            $child = $member->girlChildren()->create($data);
            if ($request->marital_status == MaritalStatus::MARRIED->value) {
                ChildHusband::create([
                    "name" => $request->partner_name,
                    "member_id" => $member->id,
                    "husband_member_id" => $request->partner_member_id,
                    "child_id" => $child->id,
                ]);
            }

        }
        DB::commit();

        return $this->responder->respond(['message' => 'لقد تم اضافه بنجاح!']);
    }

    /**
     * @param AddWifeRequest
     */
    public function updateChild(Child $child, AddChildRequest $request)
    {
        DB::beginTransaction();
        $member = $request->user();
        $child->update($request->only(["gender", "marital_status", "birth_date"]) + ["name" => ($request->name . ' ' . $member->name)]);

        if ($child->isDirty("marital_status") && $child->marital_status == MaritalStatus::MARRIED->value) {
            if ($child->gender == MemberGender::MALE->value) {
                $child->wife()->create([
                    "name" => $request->partner_name,
                    "member_id" => $member->id,
                    "wife_member_id" => $request->partner_member_id,
                ]);
            } elseif ($child->gender == MemberGender::FEMALE->value) {
                $child->husband()->create([
                    "name" => $request->partner_name,
                    "member_id" => $member->id,
                    "husband_member_id" => $request->partner_member_id,
                ]);
            }
        } elseif ($child->isDirty("marital_status") && $child->marital_status == MaritalStatus::DIVORCED->value) {
            if ($child->gender == MemberGender::MALE->value) {
                $child->wife()->delete();
            } elseif ($child->gender == MemberGender::FEMALE->value) {
                $child->husband()->delete();
            }
        }

        DB::commit();
        return $this->responder->respond(['message' => 'لقد تم تحديث بنجاح!']);
    }

    /**
     * @param AddWifeRequest
     */
    public function deleteChild(Child $child)
    {
        $child->delete();

        return $this->responder->respond(['message' => 'لقد تم حذف بنجاح!']);
    }
}
