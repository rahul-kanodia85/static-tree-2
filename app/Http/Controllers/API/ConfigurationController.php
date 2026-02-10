<?php

namespace App\Http\Controllers\API;

use App\Enums\RelationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreMessageRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Branch;
use App\Models\Category;
use App\Models\City;
use App\Models\Generation;
use App\Models\Message;
use App\Models\Setting;
use App\Models\SocialMedia;
use App\Models\Wife;
use App\Transformers\BranchesTransformer;
use App\Transformers\CategoriesTransformer;
use App\Transformers\CityTransformer;
use App\Transformers\GenerationsTransformer;
use App\Transformers\SocialMediaTransformer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Fractal\Fractal;

class ConfigurationController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * ConfigurationController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return mixed
     */
    public function index()
    {
        $social_media_icons = Fractal::create(SocialMedia::all(), new SocialMediaTransformer())->toArray();
        $branches = Fractal::create(Branch::all(), new BranchesTransformer())->toArray();
        $cities = Fractal::create(City::where('status', true)->get(), new CityTransformer())->toArray();


        $relations_types = collect(RelationTypes::cases())->map(function ($relations_type) {
            $local = request()->header('X-localization', 'ar');
            return [
                "id" => $relations_type->value,
                "value" => $relations_type->toLabel($local)
            ];
        });


        $settings = Setting::all()->map(fn($setting) => [$setting->key => $setting->value])
            ->flatMap(fn($values) => $values)
            ->toArray();
        $categories = Category::orderBy("order")->get()->groupBy("type")->map(function ($type) {
            return Fractal::create($type->all(), new CategoriesTransformer())->toArray();
        });


        return $this->responder->respond([
            'data' => [
                'image' => (json_decode($settings['thumbnail'])[0] ?? null)
                    ? Storage::disk('public')->url(last(json_decode($settings['thumbnail'])))
                    : null,
                'family_logo' => (json_decode($settings['family_logo'])[0] ?? null)
                    ? Storage::disk('public')->url(last(json_decode($settings['family_logo'])))
                    : null,
                'originalImage' => (json_decode($settings['original_image'])[0] ?? null)
                    ? Storage::disk('public')->url(last(json_decode($settings['original_image'])))
                    : null,
                'origin' => $settings['origin'],
                'live_streaming' => $settings['live_streaming'],
                'store_link' => $settings['store_link'],
                'live_streaming_type' => [
                    "key" => $settings['live_streaming_type'],
                    "text" => __("aks.live_streaming_type_values." . $settings['live_streaming_type'])
                ],
                'meeting' => $settings['meeting_title'],
                'meeting_date' => $settings['meeting_date'],
                'meeting_link' => $settings['meeting_link'],
                'show_meeting' => $settings['show_meeting'],
                'about_us' => $settings['about_us'],
                'contacts' => [
                    'phone' => $settings['contact_phone'],
                    'whatsapp_phone' => $settings['whatsapp_phone'],
                    'email' => $settings['contact_email'],
                ],
                'social_media_icons' => $social_media_icons,
                'categories' => $categories,
                'cities' => $cities,
                'branches' => $branches,
                'relations_types' => $relations_types,
                'generations' => Fractal::create(Generation::all(), new GenerationsTransformer())->toArray(),
                'family_tree_pdf' => (json_decode($settings['family_tree'])[0] ?? null)
                    ? Storage::disk('public')->url(last(json_decode($settings['family_tree'])))
                    : null,
                'generation_guide' => $settings['generation_guide'],
                'contact_us_social_media' => [
                    'facebook_link' => $settings['facebook_link'],
                    'x_link' => $settings['x_link'],
                    'instagram_link' => $settings['instagram_link'],
                    'snapchat_link' => $settings['snapchat_link'],
                ],
                'family_names' => Wife::all()->pluck('family_name')
                    ->unique()
                    ->map(fn($name) => ['name' => $name])->values()->toArray(),
            ]
        ]);
    }

    /**
     * @param StoreMessageRequest $request
     * @return mixed
     */
    public function contact(StoreMessageRequest $request)
    {
        $message = Message::create(
            $request->validated()
            +
            ['member_id' => (Auth::guard('api')->check() ? Auth::guard('api')->id() : null)]
        );
        if ($request->attachments) {
            $attachments = collect($request->attachments)
                ->map(fn($attachment) => ['attachment' => $attachment, "attachment_type" => $attachment->extension()]);
            $message
                ->attachments()
                ->createMany($attachments);
        }


        return $this->responder->respond(['message' => 'تم إرسال الرساله بنجاح!']);
    }
}
