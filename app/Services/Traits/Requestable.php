<?php

namespace App\Services\Traits;

use App\Models\Member;
use App\Models\MemberRequest;
use Illuminate\Database\Eloquent\Model;

trait Requestable
{
    /**
     * @return mixed
     */
    public function requests()
    {
        return $this->morphOne(MemberRequest::class, "requestable");
    }

    /**
     * @return void
     */
    protected static function bootRequestable()
    {
        static::created(function (Model $model) {
            $user = request()->user();
            if ($user instanceof Member) {
                $model->requests()->create(["member_id" => $user->id]);
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty("status")) {
                $model->requests()->update(["status" => $model->status]);
            }
        });
    }
}
