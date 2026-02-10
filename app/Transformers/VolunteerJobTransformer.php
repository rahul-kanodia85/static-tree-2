<?php

namespace App\Transformers;


use App\Models\VolunteerJob;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class VolunteerJobTransformer extends TransformerAbstract
{

    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        'steps', 'attachments'
    ];

    /**
     * A Fractal transformer.
     *
     * @param VolunteerJob $volunteer_job
     * @return array
     */
    public function transform(VolunteerJob $volunteer_job)
    {
        return [
            'id' => $volunteer_job->id,
            'title' => $volunteer_job->title,
            'description' => $volunteer_job->description,
            'address' => $volunteer_job->address,
            'phone' => $volunteer_job->phone,
            'cost' => $volunteer_job->cost,
            'google_map_link' => $volunteer_job->google_map_link,
            'is_free' => !$volunteer_job->cost,
            'image' => $volunteer_job->image ? Storage::disk('public')->url($volunteer_job->image) : null,
            'date' => $volunteer_job->created_at->translatedFormat("Y/m/d"),
            'time' => $volunteer_job->created_at->translatedFormat("h:m a")
        ];
    }

    /**
     * @param VolunteerJob $volunteer_job
     * @return Primitive
     */
    public function includeSteps(VolunteerJob $volunteer_job)
    {
        return $this->primitive(
            collect(json_decode($volunteer_job->steps))->map(fn($step_item) => $step_item)
        );
    }

    /**
     * @param VolunteerJob $volunteer_job
     * @return Collection|Primitive
     */
    public function includeAttachments(VolunteerJob $volunteer_job)
    {
        return $volunteer_job->attachments()->exists()
            ? $this->collection($volunteer_job->attachments, new AttachmentTransformer)
            : $this->primitive(null);
    }
}
