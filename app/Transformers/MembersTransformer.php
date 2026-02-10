<?php

namespace App\Transformers;

use App\Models\Member;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;
use Spatie\Fractal\Fractal;

class MembersTransformer extends TransformerAbstract
{
    /**
     * @var array|string[]
     */
    protected array $defaultIncludes = [
        'socialMedia',
        'branch',
        'city',
        'daughters',
        'sons',
        'wives',
        'unread_notifications_count'
    ];

    /**
     * A Fractal transformer.
     *
     * @param Member $member
     * @return array
     */
    public function transform(Member $member)
    {
        return [
            'id' => $member->id,
            'name' => $member->name,
            'phone' => $member->phone,
            'email' => $member->email,
            'country_code' => $member->country_code,
            'avatar' => $member->avatar ? Storage::disk('public')->url($member->avatar) : null,
            'birth_date' => $member->birth_date,
            'job' => $member->job,
            'gender_code' => $member->gender->value,
            'gender_text' => $member->gender->toLabel(request()->header('X-localization', 'ar')),
            'code' => /*$member->ID_number ?:*/ $member->id,
            'national_id' => $member->ID_number,
            'latest_courses' => Fractal::create(
                $member->courses()->orderByDesc('id')->take(4)->get(),
                new CoursesTransformer(),
                CustomDataSerializer::class
            )->toArray(),
            'has_more_courses' => $member->courses()->count() > 4,
            'about' => $member->about,
            'mother_name' => $member->mother_name,
            'hide_phone' => $member->hide_phone,
            'linked_in' => $member->linked_in,
            'wives_count' => $member->wives()->approved()->count(),
            'daughters_count' => $member->children()->daughters()->approved()->count(),
            'sons_count' => $member->children()->sons()->approved()->count(),
            'enable_notifications' => (bool)$member->enable_notifications,
            'enable_newborn_notification' => (bool)$member->enable_newborn_notification,
            'enable_death_case_notification' => (bool)$member->enable_death_case_notification,
            'enable_marriage_notification' => (bool)$member->enable_marriage_notification,
        ];
    }

    /**
     * @param Member $member
     * @return Item
     */
    public function includeBranch(Member $member)
    {
        return $this->item($member->branch, new BranchesTransformer());
    }

    /**
     * @param Member $member
     * @return Item
     */
    public function includeCity(Member $member)
    {
        return $this->item($member->city, new CityTransformer());
    }

    /**
     * @param Member $member
     * @return Collection
     */
    public function includeSocialMedia(Member $member)
    {
        return $this->collection($member->socialMedia, new MemberSocialMediaTransformer());
    }


    /**
     * @param Member $member
     * @return Collection|Primitive
     */
    public function includeDaughters(Member $member)
    {
        $daughters = $member->children()->daughters()->approved()->get();

        return $daughters
            ? $this->collection($daughters, new ChildTransformer())
            : $this->primitive(null);
    }

    /**
     * @param Member $member
     * @return Collection|Primitive
     */
    public function includeSons(Member $member)
    {
        $sons = $member->children()->sons()->approved()->get();

        return $sons
            ? $this->collection($sons, new ChildTransformer())
            : $this->primitive(null);
    }

    /**
     * @param Member $member
     * @return Collection|Primitive
     */
    public function includeWives(Member $member)
    {
        $wives = $member->wives()->approved()->get();

        return $wives
            ? $this->collection($wives, new WifeTransformer())
            : $this->primitive(null);
    }

    /**
     * @param Member $member
     * @return Primitive
     */
    public function includeUnreadNotificationsCount(Member $member)
    {
        return $this->primitive($member->notifications()->unRead()->count());
    }
}
