<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreProductRequest;
use App\Http\Requests\API\UpdateProductRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Media;
use App\Models\Product;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\ProductsFilters;
use App\Transformers\ProductTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\Fractal\Fractal;

class ProductsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * ProductsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Get list of products with filters
     *
     * @param ProductsFilters $filters
     * @return JsonResponse
     */
    public function index(ProductsFilters $filters)
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        $products = Product::with(['productType'])
            ->filter($filters)
            ->orderBy('id', 'desc')
            ->paginate(APIServiceProvider::ItemsPerPage);

        $transformedProducts = Fractal::create($products->items(), new ProductTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($products, $transformedProducts);
    }

    /**
     * Get product details
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        $product = Product::with(['productType', 'media'])
            ->findOrFail($id);

        $transformedProduct = Fractal::create($product, new ProductTransformer())
            ->parseIncludes(['product_type', 'media'])
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($transformedProduct);
    }

    /**
     * Store a new product
     *
     * @param StoreProductRequest $request
     * @return JsonResponse
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        DB::beginTransaction();
        try {
            // Create product
            $product = Product::create($request->only([
                'name',
                'product_type_id',
                'description',
                'price',
                'image',
            ]));

            // Handle main image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products/images', 'public');
                $product->update(['image' => $imagePath]);
            }

            // Handle media files
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $mediaFile) {
                    $mediaPath = $mediaFile->store('products/media', 'public');
                    Media::create([
                        'mediable_id' => $product->id,
                        'mediable_type' => Product::class,
                        'attachment' => $mediaPath,
                        'attachment_type' => 'image',
                    ]);
                }
            }

            DB::commit();

            $product->load(['productType', 'media']);
            $transformedProduct = Fractal::create($product, new ProductTransformer())
                ->parseIncludes(['product_type', 'media'])
                ->withResourceName('data')
                ->toArray();

            return $this->responder->respond($transformedProduct);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product creation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $request->all(),
            ]);
            return $this->responder->respondWithError(
                __('aks.failed_to_create_product') . ' ' . (config('app.debug') ? $e->getMessage() : ''),
                500
            );
        }
    }

    /**
     * Update a product
     *
     * @param UpdateProductRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateProductRequest $request, $id): JsonResponse
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        DB::beginTransaction();
        try {
            $product = Product::findOrFail($id);

            // Update product fields
            $updateData = [];
            if ($request->has('name')) {
                $updateData['name'] = $request->name;
            }
            if ($request->has('product_type_id')) {
                $updateData['product_type_id'] = $request->product_type_id;
            }
            if ($request->has('description')) {
                $updateData['description'] = $request->description;
            }
            if ($request->has('price')) {
                $updateData['price'] = $request->price;
            }

            // Handle main image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $imagePath = $request->file('image')->store('products/images', 'public');
                $updateData['image'] = $imagePath;
            }

            $product->update($updateData);

            // Handle media files - add new ones
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $mediaFile) {
                    $mediaPath = $mediaFile->store('products/media', 'public');
                    Media::create([
                        'mediable_id' => $product->id,
                        'mediable_type' => Product::class,
                        'attachment' => $mediaPath,
                        'attachment_type' => 'image',
                    ]);
                }
            }

            // Handle media deletion if needed (you can add a delete_media parameter)
            if ($request->has('delete_media') && is_array($request->delete_media)) {
                $product->media()
                    ->whereIn('id', $request->delete_media)
                    ->get()
                    ->each(function ($media) {
                        if ($media->attachment) {
                            Storage::disk('public')->delete($media->attachment);
                        }
                        $media->delete();
                    });
            }

            DB::commit();

            $product->load(['productType', 'media']);
            $transformedProduct = Fractal::create($product, new ProductTransformer())
                ->parseIncludes(['product_type', 'media'])
                ->withResourceName('data')
                ->toArray();

            return $this->responder->respond($transformedProduct);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product update failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $request->all(),
            ]);
            return $this->responder->respondWithError(
                __('aks.failed_to_update_product') . ' ' . (config('app.debug') ? $e->getMessage() : ''),
                500
            );
        }
    }
}

