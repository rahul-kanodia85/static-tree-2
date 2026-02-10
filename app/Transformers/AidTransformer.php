<?php

namespace App\Transformers;

use App\Models\Aid;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class AidTransformer extends TransformerAbstract
{
    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        'attachments',
        'uploaded_attachments_titles',
        'recommenders',
        'comments'
    ];

    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = ['aid_type', 'city'];


    /**
     * A Fractal transformer.
     *
     * @param Aid $aid
     * @return array
     */
    public function transform(Aid $aid)
    {
        return [
            'id' => $aid->id,
            'name' => $aid->name,
            'phone' => $aid->phone,
            'national_id' => $aid->national_id,
            'house_status' => $aid->house_status,
            'house_status_text' => __("aks.house_status_list.$aid->house_status"),
            'rent_value' => $aid->rent_value,
            'social_status' => $aid->social_status,
            'social_status_text' => __("aks.social_status_list.$aid->social_status"), //locale
            'num_boys' => $aid->num_boys,
            'num_girls' => $aid->num_girls,
            'is_employee' => $aid->is_employee,
            'is_father_live' => $aid->is_father_live,
            'is_mother_live' => $aid->is_mother_live,
            'has_insurance' => $aid->has_insurance,
            'insurance_value' => $aid->insurance_value,
            'has_citizen_account' => $aid->has_citizen_account,
            'citizen_account_value' => $aid->citizen_account_value,
            'reason' => $aid->reason,
            'status' => $aid->status,
            'status_text' => __("aks.status_list.$aid->status"),
            'date' => $aid->created_at->translatedFormat("Y/m/d"),
            'time' => $aid->created_at->translatedFormat("h:m a")
        ];
    }

    /**
     * @param Aid $aid
     * @return Primitive
     */
    public function includeUploadedAttachmentsTitles(Aid $aid)
    {
        return $this->primitive(
            json_decode($aid->uploaded_attachments)
        );
    }

    /**
     * @param Aid $aid
     * @return Collection|Primitive
     */
    public function includeAttachments(Aid $aid)
    {
        return $aid->attachments()->exists()
            ? $this->collection($aid->attachments, new AttachmentTransformer)
            : $this->primitive(null);
    }

    /**
     * @param Aid $aid
     * @return Collection|Primitive
     */
    public function includeRecommenders(Aid $aid)
    {
        return $aid->recommenders()->exists()
            ? $this->collection($aid->recommenders, new AidRecommenderTransformer)
            : $this->primitive(null);
    }

    /**
     * @param Aid $aid
     * @return Item|Primitive
     */
    public function includeCity(Aid $aid)
    {
        $city = $aid->city;
        return $city
            ? $this->item($aid->city, new CityTransformer)
            : $this->primitive(null);
    }

    /**
     * @param Aid $aid
     * @return Item
     */
    public function includeAidType(Aid $aid)
    {
        return $this->item($aid->aidType, new CategoriesTransformer);
    }

    /**
     * @param Aid $aid
     * @return Collection|Primitive
     */
    public function includeComments(Aid $aid)
    {
        return $aid->comments()->exists()
            ? $this->collection($aid->comments()->orderBy('id', 'DESC')->get(), new AidCommentTransformer())
            : $this->primitive(null);
    }
}
