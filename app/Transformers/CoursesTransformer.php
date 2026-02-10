<?php

namespace App\Transformers;

use App\Models\Course;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class CoursesTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @return array
     */
    public function transform(Course $course): array
    {
        return [
            'id' => $course->id,
            'image' => Storage::disk('public')->url($course->image)
        ];
    }
}
