<?php

namespace App\Http\Controllers\API\Tree;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Branch;
use App\Models\FamilyTree;
use App\Models\Person;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\PersonFilters;
use App\Services\Filters\Elements\TreeFilters;
use App\Transformers\CustomDataSerializer;
use App\Transformers\MembersTransformer;
use App\Transformers\TreeMemberTransformer;
use App\Transformers\TreeTransformer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Spatie\Browsershot\Browsershot;

class TreeController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected $responder;

    /**
     * CoursesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return mixed
     */
    public function index(PersonFilters $filters)
    {
        $treeMembers = Person::filter($filters)->whereNull('member_id')->paginate(APIServiceProvider::ItemsPerPage);

        $transformedTreeMembers = Fractal::create(
            $treeMembers->items(),
            new TreeMemberTransformer(),
            CustomDataSerializer::class
        )->withResourceName('data')->toArray();

        return $this->responder->respondWithPagination($treeMembers, $transformedTreeMembers);
    }


    /**
     * @return mixed
     */
    public function search(TreeFilters $filters)
    {
        // If 'load' parameter is present, return a custom list of path/nickname pairs.
        if (request()->has('load')) {
            $nodes = FamilyTree::filter($filters)->pluck('name', 'path')->map(function ($name) {
                return trim(explode(' ', $name)[0]);
            });;
            return $this->responder->respond($nodes);
        }

        // If a specific path is requested, fetch that single node.
        if (request()->has('path')) {
            $tree_node = FamilyTree::with(['member', 'branch', 'generation'])->filter($filters)->first();

            if (!$tree_node) {
                return $this->responder->respond(['data' => null]);
            }

            $transformed_tree_node = Fractal::create(
                $tree_node,
                new TreeTransformer(true),
                CustomDataSerializer::class
            )
                ->parseIncludes(["branch", "family_member_position", "generation"])
                ->withResourceName('data')
                ->toArray();

            return $this->responder->respond($transformed_tree_node);
        }

        if (request()->has('branch') && request()->boolean('show_all') && count(request()->all()) === 2) {
            $branchModelId = request('branch');
            $branch = Branch::find($branchModelId);

            // A branch from the 'branches' table must exist and have a corresponding root node in the 'tree' table.
            if (!$branch) {
                return $this->responder->respond(['data' => []]);
            }

            $items = FamilyTree::where('branch_id', $branchModelId)->get();

            $transformed_tree_list = Fractal::create(
                $items,
                new TreeTransformer(),
                CustomDataSerializer::class
            )
                ->parseIncludes(["branch", "family_member_position", "generation"])
                ->withResourceName('data')
                ->toArray();

            return $this->responder->respond($transformed_tree_list);
        }

        $query = FamilyTree::with(['branch', 'generation'])->filter($filters);

        // If 'show_all' is requested, return all results without pagination.
        if (request()->boolean('show_all')) {
            $results = $query->get();
            $items = $results;
        } else {
            // Default paginated search for other filters
            $perPage = request()->input('per_page', APIServiceProvider::ItemsPerPage);
            $results = $query->paginate($perPage);
            $items = $results->items();
        }

        $transformed_tree_list = Fractal::create(
            $items,
            new TreeTransformer(),
            CustomDataSerializer::class
        )
            ->parseIncludes(["branch", "family_member_position", "generation"])
            ->withResourceName('data')
            ->toArray();
        if (request()->boolean('show_all')) {
            return $this->responder->respond($transformed_tree_list);
        }
        return $this->responder->respondWithPagination($results, $transformed_tree_list);
    }

    public function DownloadPDF(Request $request)
    {

        $content = $request->input('content');

        // --- Parse HTML and update image src ---
        /*libxml_use_internal_errors(true); // Suppress DOM warnings
        $dom = new \DOMDocument();

        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $content);

        $images = $dom->getElementsByTagName('img');

        foreach ($images as $img) {
            $src = $img->getAttribute('src');

            // Example: Convert relative path to full URL
            if (!preg_match('/^https?:\/\//', $src)) {
                // If relative, prepend with public path or asset()
                $newSrc = public_path('assets\media\tree\tree_chroma_final-0qP_ODoH.png'); // for server path
                //$newSrc = asset($src);     // for full URL
                $img->setAttribute('src', $newSrc);
            }

        }

        // Save updated HTML
        $content = $dom->saveHTML();*/

        $css = file_get_contents(public_path('assets/fontend-css/styles.css'));
        $css .= file_get_contents(public_path('assets/fontend-css/index.css'));
        $css .= file_get_contents(public_path('assets/fontend-css/styles-second.css'));
        $css .= file_get_contents(public_path('assets/fontend-css/styles.module.css'));

        $html = '<html><head><meta charset=\'utf-8\'><style>' . $css . '</style></head><body>' . $content . '</body></html>';

        $pdf = Pdf::loadHTML($html)
            ->setPaper('a3', 'landscape');

        // File name (unique)
        $fileName = 'DowloadPdf/TreePdf_' . time() . '.pdf';

        // Save to storage/app/public/reports
        Storage::disk('public')->put($fileName, $pdf->output());

        // Get full URL
        $fileUrl = asset('storage/' . $fileName);

        // Return JSON response with link
        return response()->json([
            'success' => true,
            'message' => 'PDF generated successfully',
            'file_url' => $fileUrl
        ]);
    }

    public function upload(Request $request)
    {
        if (!$request->hasFile('file')) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $uploaded = $request->file('file');
        $storedPath = $uploaded->store('screenshots', 'public');
        $fullImagePath = storage_path("app/public/{$storedPath}");

        $html = '
            <html>
            <head>
                <style>
                    @page { margin: 0; }   /* remove default margins */
                    body { margin: 0; padding: 0; }
                    img { display: block; width: 100%; height: auto; }
                </style>
            </head>
            <body>
                <img src="file://' . $fullImagePath . '" style="width:100%; height:auto;">
            </body>
            </html>
        ';

        // ✅ Use loadHTML (not loadView)
        $pdf = Pdf::loadHTML($html)
            ->setPaper('a3', 'landscape');

        // File name (unique)
        $fileName = 'DowloadPdf/TreePdf_' . time() . '.pdf';

        // Save to storage/app/public/reports
        Storage::disk('public')->put($fileName, $pdf->output());

        // Get full URL
        $fileUrl = asset('storage/' . $fileName);

        // Return JSON response with link
        return response()->json([
            'success' => true,
            'message' => 'PDF generated successfully',
            'file_url' => $fileUrl
        ]);
    }

    public function GetWithUrl(Request $request)
    {

        $fileName = 'TreePdf_' . time() . '.pdf';

        $path = storage_path('app/public/DowloadPdf/' . $fileName);
        putenv('HOME=/opt/bitnami/apache/htdocs/static-tree/storage');
        Browsershot::url($request->url)
            ->setChromePath('/usr/bin/google-chrome')
            ->setOption('landscape', true)
            ->showBackground()
            ->waitUntilNetworkIdle() // wait until all requests are finished
            ->noSandbox()
            ->setDelay(35000) // wait 35 seconds before capturing (35000 ms)
            ->save($path);

        // Get full URL
        $fileUrl = asset('storage/DowloadPdf/' . $fileName);

        // Return JSON response with link
        return response()->json([
            'success' => true,
            'message' => 'PDF generated successfully',
            'file_url' => $fileUrl
        ]);
    }
}
