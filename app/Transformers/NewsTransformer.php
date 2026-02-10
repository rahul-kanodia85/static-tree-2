<?php

namespace App\Transformers;

use Alkoumi\LaravelHijriDate\Hijri;
use App\Models\News;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\NullResource;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class NewsTransformer extends TransformerAbstract
{
    /**
     * List of resources to automatically include
     *
     * @var array
     */
    protected array $defaultIncludes = [
        'category', 'images'
    ];

    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        'comments'
    ];

    /**
     * A Fractal transformer.
     *
     * @param News $news
     * @return array
     */
    public function transform(News $news)
    {
        return [
            'id' => $news->id,
            'title' => $news->title,
            'description' => $this->removeHtmlAndPhp(str_replace('//', 'https://', $news->description)),
            'description_without_videos' => $this->removeHtmlAndPhp(preg_replace('/<iframe.*?<\/iframe>/is', '', $news->description)),
            'thumbnail' => $news->thumbnail ? Storage::disk('public')->url($news->thumbnail) : null,
            'icon' => $news->icon ? Storage::disk('public')->url($news->icon) : null,
            'first_text' => $news->first_text,
            'second_text' => $news->second_text,
            'latitude' => $news->latitude,
            'longitude' => $news->longitude,
            'release_date_hijri' => Hijri::Date('Y/m/j', $news->release_date),
            'releaseDate' => Carbon::parse($news->release_date)->format("Y/m/d"),
            'type' => $news->category_id,
            'view_type' => $news->view_type == 1 ? 'vertical' : ((string)$news->view_type == "0" ? 'horizontal' : null)
        ];
    }

    /**
     * @param News $news
     * @return Item|NullResource|Primitive
     */
    public function includeCategory(News $news)
    {
        return $news->category
            ? $this->item($news->category, new CategoriesTransformer())
            : $this->primitive(null);
    }

    /**
     * @param News $news
     * @return Collection|NullResource
     */
    public function includeComments(News $news)
    {
        return $news->comments()->approved()->exists()
            ? $this->collection($news->comments()->approved()->get(), new CommentsTransformer())
            : $this->null();
    }

    /**
     * @param News $news
     * @return Collection|NullResource
     */
    public function includeImages(News $news)
    {
        return $news->images()->exists()
            ? $this->collection($news->images, new NewsImagesTransformer())
            : $this->null();
    }

    public function removeHtmlAndPhp($input)
    {
        $noPhp = preg_replace('/<\?(?:php|=)?[\s\S]*?\?>/i', '', $input);

        // 2) Convert common HTML entities to characters (e.g., &nbsp; -> space)
        //    Use ENT_QUOTES to decode both single and double quotes
        $decoded = html_entity_decode($noPhp, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // 3) Strip remaining HTML tags
        $noHtml = strip_tags($decoded);

        // 4) Normalize whitespace (collapse multiple spaces/newlines)
        //    Replace non-breaking spaces that may remain after decoding
        $noNbsp = str_replace("\xC2\xA0", ' ', $noHtml); // UTF-8 NBSP
        $clean = preg_replace('/[ \t]+/', ' ', $noNbsp); // collapse spaces/tabs
        $clean = preg_replace('/\R{3,}/', "\n\n", $clean); // limit blank lines

        // 5) Trim
        return trim($clean);
    }
}
