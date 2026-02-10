<?php

namespace App\Models;

use App\Enums\MemberGender;
use App\Enums\MemberStatuses;
use App\Notifications\OTPNotification;
use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use Carbon\Carbon;
use Ichtrojan\Otp\Otp;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class Member extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, HasUploads, Filterable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone',
        'branch_id',
        'city_id',
        'email',
        'country_code',
        'password',
        'avatar',
        'birth_date',
        'job',
        'gender',
        'status',
        'about',
        'ID_number',
        'mother_name',
        'hide_phone',
        'linked_in',
        'is_notables',
        'family_position_id',
        'verified_to_reset_password',
        'enable_notifications',
        'enable_newborn_notification',
        'enable_death_case_notification',
        'enable_marriage_notification',
    ];

    /**
     * @var string[]
     */
    protected static $uploads = ['avatar'];

    /**
     * @var \class-string[]
     */
    protected $casts = [
        'status' => MemberStatuses::class,
        'gender' => MemberGender::class
    ];

    /**
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * @param $password
     * @return void
     */
    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = Hash::make($password);
    }

    /**
     * @return HasMany
     */
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    /**
     * @return BelongsTo
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }


    /**
     * @return BelongsTo
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * @return BelongsToMany
     */
    public function socialMedia()
    {
        return $this->belongsToMany(SocialMedia::class, 'member_social_media')
            ->withPivot('link_value', 'status')
            ->withTimestamps();
    }

    /**
     * @return HasMany
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * @return HasMany
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * @return BelongsTo
     */
    public function position()
    {
        return $this->belongsTo(FamilyPosition::class, 'family_position_id');
    }

    /**
     * @return HasMany
     */
    public function aids()
    {
        return $this->hasMany(Aid::class);
    }

    /**
     * @return HasMany
     */
    public function services()
    {
        return $this->hasMany(Service::class);
    }

    /**
     * @return HasMany
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * @return HasMany
     */
    public function newborn()
    {
        return $this->hasMany(Newborn::class);
    }

    /**
     * @return HasMany
     */
    public function deathCase()
    {
        return $this->hasMany(DeathCase::class);
    }

    /**
     * @return HasMany
     */
    public function requests()
    {
        return $this->hasMany(MemberRequest::class);
    }

    /**
     * @return HasMany
     */
    public function wives()
    {
        return $this->hasMany(Wife::class);
    }

    /**
     * @return HasMany
     */
    public function children()
    {
        return $this->hasMany(Child::class);
    }

    /**
     * @return HasMany
     */
    public function boyChildren()
    {
        return $this->hasMany(Child::class)->sons();
    }

    /**
     * @return HasMany
     */
    public function girlChildren()
    {
        return $this->hasMany(Child::class)->daughters();
    }

    /**
     * @return HasMany
     */
    public function childHusbands()
    {
        return $this->hasMany(ChildHusband::class);
    }

    /**
     * @return HasMany
     */
    public function childWives()
    {
        return $this->hasMany(ChildWife::class);
    }

    /**
     * @param Child $child
     * @return bool
     */
    public function hasChild(Child $child)
    {
        return $child->member_id == $this->id;
    }

    /**
     * @param $q
     * @return mixed
     */
    public function scopeSearch($q): mixed
    {
        if (request()->q)
            $q->where('name', 'like', "%" . request()->q . "%")
                ->orWhere('ID_number', 'like', "%" . request()->q . "%")
                ->orWhere('job', 'like', "%" . request()->q . "%");
        else
            $q->where('id', 0);

        return $q;
    }

    /**
     * @param $phone
     * @param bool $guest
     * @return string
     */
    public function sendOTPNotification($phone, bool $guest = false)
    {
        // Get user's old OTP if exists.
        $user_otp = DB::table('otps')->orderByDesc('id')->where('identifier', $phone)->first();

        // Default message to check message for OTP because the old OTP token still valid.
        $currentValidity = $user_otp
            ? now()->diffInSeconds(Carbon::parse($user_otp->created_at))
            : false;
        $isValid = $currentValidity === false ?: (abs($currentValidity) <= (60));
        $message = trans('translation.default-otp-message', [
            'time' => (
            $user_otp && $isValid
                ? (trans('translation.after') . ' ' . round((60 - abs($currentValidity))) . ' ' . trans('translation.seconds'))
                : ''
            )
        ]);

        // Generate a new token if the old one expired.
        if (!isset($user_otp->id) || !$isValid || !$user_otp->valid) {
            DB::table('otps')->where('identifier', $phone)->delete();
            $otp = (new Otp)->generate($phone, 'numeric',4,30);
            $this->notify(new OTPNotification($phone, $otp->token));
            $message = trans('translation.otp-sent');
        }

        return $message;
    }
}
