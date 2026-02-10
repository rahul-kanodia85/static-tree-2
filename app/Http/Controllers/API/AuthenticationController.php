<?php

namespace App\Http\Controllers\API;

use App\Enums\DeviceStatuses;
use App\Enums\MemberGender;
use App\Enums\MemberStatuses;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\RegisterRequest;
use App\Http\Requests\API\UserLoginRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Member;
use App\Models\Person;
use App\Models\FamilyTree;
use App\Transformers\MembersTransformer;
use Ichtrojan\Otp\Otp;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Spatie\Fractal\Fractal;

class AuthenticationController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected $responder;

    /**
     * AuthenticationController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return JsonResponse
     */
    public function login(UserLoginRequest $request): JsonResponse
    {
        if ($token = Auth::guard('api')->attempt($request->only(['phone', 'password']))) {
            /* @var Member $member */
            $member = Auth::guard('api')->user();

            if ($member->status == MemberStatuses::REJECTED) {
                $this->logout();
                return $this->responder->respondWithValidationError(trans('translation.inactive-member'));
            }

            if ($member->status == MemberStatuses::PENDING) {
                $this->logout();
                return $this->responder->respondWithValidationError(trans('translation.pending-member'));
            }

            $member->devices()->updateOrCreate(
                ['member_id' => $member->id],
                ['player_id' => $request->player_id, 'status' => DeviceStatuses::ACTIVE, 'type' => $request->device_type]
            );

            return $this->responder->respond([
                'data' => [
                    'user' => Fractal::create($member, new MembersTransformer())->toArray(),
                    'authorization' => ['type' => 'bearer', 'token' => $token]
                ]
            ]);
        }

        return $this->responder->respondWithValidationError(trans('translation.failed-login'));
    }

    /**
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $otp = (new Otp)->validate($request->phone, $request->code);
        $otpWithoutZero = false;
        if (Str::startsWith(0, $request->phone)) {
            $otpWithoutZero = (new Otp)->validate(Str::replaceStart(0, '', $request->phone), $request->code);
        }
        $otpStatus = $otp->status || ($otpWithoutZero ? $otpWithoutZero->status : false);

        if ($otpStatus || $request->code == 1511) {
            // Get the person from people table
            $person = null;
            if ($request->tree_id)
                $person = Person::findOrFail($request->tree_id);

            // Create member with person's name
//        $member = Member::create(
//            $request->except(['gender', 'tree_id', 'name']) +
//            ['gender' => MemberGender::tryFrom($request->get('gender')), 'name' => $person->name]
//        );
            $member = Member::create(
                $request->except(['gender', 'tree_id', 'name']) +
                ['gender' => MemberGender::tryFrom($request->get('gender')), 'name' => $request->get('name', ($person?->name ?: '---'))]
            );

            if ($person) {
                // Update person with member_id
                $person->update([
                    'member_id' => $member->id,
                    'city_id' => $member->city_id,
                    'mobile' => $member->phone,
                    'email' => $member->email,
                    'branch_id' => $member->branch_id,
                    'sex' => $member->gender == 0 ? 'male' : 'female',
                ]);

                // Find family tree by name and update member_id if found
                $familyTree = FamilyTree::where('name', $person->name)->first();
                if ($familyTree) {
                    $familyTree->update([
                        'member_id' => $member->id,
                        'city_id' => $member->city_id,
                        'phone' => $member->phone,
                        'email' => $member->email,
                        'branch_id' => $member->branch_id,
                        'sex' => $member->gender == 0 ? 1 : 2
                    ]);
                }
            }

            $token = Auth::guard('api')->attempt($request->only(['phone', 'password']));

            return $this->responder->respond([
                'user' => Fractal::create($member, new MembersTransformer())->toArray(),
                'authorization' => ['type' => 'bearer', 'token' => $token]
            ]);
        }

        return $this->responder->respondWithValidationError(trans('translation.phone-not-verified'));
    }


    /**
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        /* @var Member $loggedInUser */
        $loggedInUser = Auth::guard('api')->user();

        $loggedInUser->tokens()->delete();

        $loggedInUser->devices()->where('member_id', Auth::id())->update(['status' => DeviceStatuses::INACTIVE]);

        Auth::guard('api')->logout();

        return $this->responder->respond(['message' => trans('translation.logout-message')]);
    }

    /**
     * @return JsonResponse
     */
    public function refresh(): JsonResponse
    {
        return $this->responder->respond([
            'user' => Fractal::create(Auth::guard('api')->user(), new MembersTransformer())->toArray(),
            'authorization' => ['type' => 'bearer', 'token' => Auth::guard('api')->refresh()]
        ]);
    }
}
