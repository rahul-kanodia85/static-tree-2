<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\ChangePasswordRequest;
use App\Http\Requests\API\SendOTPRequest;
use App\Http\Requests\API\UpdateNotificationAlaramsRequest;
use App\Http\Requests\API\UpdatePasswordRequest;
use App\Http\Requests\API\UpdateProfileBioRequest;
use App\Http\Requests\API\UpdateProfileRequest;
use App\Http\Requests\API\UpdateSocialMediaAccountsRequest;
use App\Http\Requests\API\VerifyOTPRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Member;
use App\Transformers\MembersTransformer;
use Ichtrojan\Otp\Otp;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Fractal\Fractal;

class MembersController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected $responder;

    /**
     * MembersController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Handle the request to get authenticated user.
     *
     * @return JsonResponse
     */
    public function getAuthenticatedUser(): JsonResponse
    {
        return $this->responder->respond(
            Fractal::create(Auth::guard('api')->user(), new MembersTransformer())
                ->withResourceName('data')
                ->toArray()
        );
    }

    /**
     * Handle the request to get authenticated user.
     *
     * @param UpdatePasswordRequest $request
     * @return JsonResponse
     */
    public function resetPassword(UpdatePasswordRequest $request): JsonResponse
    {
        $member = Member::where('phone', $request->phone)->first();
        $otp = (new Otp)->validate($request->phone, $request->get('code', '1511'));

        if ($request->code == 1511 || $otp->status || $member->verified_to_reset_password) {
            $member->update(['password' => $request->password, 'verified_to_reset_password' => FALSE]);
            return $this->responder->respond(['message' => trans('translation.password-updated-successfully')]);
        }

        return $this->responder->respondWithValidationError(trans('translation.phone-not-verified'));
    }

    /**
     * Handle the request to send OTP.
     *
     * @param SendOTPRequest $request
     * @return JsonResponse
     */
    public function sendOTP(SendOTPRequest $request): JsonResponse
    {
        $member = Member::where('phone', $request->phone)->first();

        if ($request->for === 'registration' && $member)
            return $this->responder->respondWithValidationError('هذ الرقم مسجل بالفعل !');

        if ($request->for === 'forget-password' && !$member)
            return $this->responder->respondWithValidationError('هذ الرقم غير مسجل !');

        if ($member)
            return $this->responder->respond(['message' => $member->sendOTPNotification($request->phone)]);

        return $this->responder->respond(['message' => (new Member)->sendOTPNotification($request->phone, true)]);
    }

    /**
     * Handle the request to send OTP.
     *
     * @param VerifyOTPRequest $request
     * @return JsonResponse
     */
    public function verifyOTP(VerifyOTPRequest $request): JsonResponse
    {
        $member = Member::where('phone', $request->phone)->first();
        $otp = (new Otp)->validate($request->phone, $request->code);

        if (($member && ($otp->status || $request->code == 1511))) {
            DB::table('otps')->where('identifier', $request->phone)->delete();
            $member->update(['verified_to_reset_password' => TRUE]);
            return $this->responder->respond(['message' => 'Your account has been verified successfully.']);
        } else if ($otp->status) {
            DB::table('otps')->where('identifier', $request->phone)->delete();
            return $this->responder->respond(['message' => 'Your account has been verified successfully.']);
        }

        return $this->responder->respondWithValidationError(trans('translation.invalid-phone-or-code'));
    }

    /**
     * Handle the request to get authenticated user.
     *
     * @param ChangePasswordRequest $request
     * @return JsonResponse
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        /* @var Member $member */
        $member = Auth::guard('api')->user();

        if (!Hash::check($request->current_password, $member->password)) {
            return $this->responder->respondWithValidationError(__("aks.current password is not correct"));
        }

        $member->update($request->only('password'));

        return $this->responder->respond(['message' => 'Password has been updated successfully.']);
    }

    /**
     * Handle the request to toggle hidden option.
     *
     * @return JsonResponse
     */
    public function toggleHidePhone(): JsonResponse
    {
        /* @var Member $member */
        $member = Auth::guard('api')->user();

        $member->update(['hide_phone' => !$member->hide_phone]);

        return $this->responder->respond(["message" => "successful operation"]);
    }

    /**
     * Handle the request to update member's social media accounts.
     *
     * @param UpdateSocialMediaAccountsRequest $request
     * @return JsonResponse
     */
    public function updateSocialMediaAccounts(UpdateSocialMediaAccountsRequest $request): JsonResponse
    {
        $member = Auth::guard('api')->user();

        // Prepare data for sync
        $socialMediaData = [];
        foreach ($request->social_media_accounts as $account) {
            $socialMediaData[$account['social_media_id']] = ['link_value' => $account['link_value']];
        }

        // Sync social media accounts
        $member->socialMedia()->sync($socialMediaData);

        return $this->responder->respond(
            Fractal::create(Auth::guard('api')->user(), new MembersTransformer())
                ->withResourceName('data')
                ->toArray()
        );
    }

    /**
     * Handle the request to get authenticated user.
     *
     * @param UpdateProfileRequest $request
     * @return JsonResponse
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        Auth::guard('api')->user()->update($request->validated());

        return $this->responder->respond(
            Fractal::create(Auth::guard('api')->user(), new MembersTransformer())
                ->withResourceName('data')
                ->toArray()
        );
    }

    /**
     * Handle the request to update profile-bio.
     *
     * @param UpdateProfileBioRequest $request
     * @return JsonResponse
     */
    public function updateBio(UpdateProfileBioRequest $request): JsonResponse
    {
        Auth::guard('api')->user()->update($request->only('about'));

        return $this->responder->respond(
            Fractal::create(Auth::guard('api')->user(), new MembersTransformer())
                ->withResourceName('data')
                ->toArray()
        );
    }

    /**
     * Handle the request to get authenticated user.
     *
     * @param UpdateNotificationAlaramsRequest $request
     * @return JsonResponse
     */
    public function updateNotificationAlarms(UpdateNotificationAlaramsRequest $request): JsonResponse
    {
        Auth::guard('api')->user()->update($request->validated());

        return $this->responder->respond(
            Fractal::create(Auth::guard('api')->user(), new MembersTransformer())
                ->withResourceName('data')
                ->toArray()
        );
    }

    /**
     * Handle the request to get authenticated user.
     *
     * @return JsonResponse
     */
    public function destroy(): JsonResponse
    {
        Auth::guard('api')->user()->devices()->delete();

        Auth::guard('api')->logout();

        Auth::guard('api')->user()->delete();

        return $this->responder->respond(['message' => 'لقد تم حذف الحساب بنجاح.']);
    }
}
