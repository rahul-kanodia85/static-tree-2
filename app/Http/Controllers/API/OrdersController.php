<?php

namespace App\Http\Controllers\API;

use App\Enums\OrderStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreOrderRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Order;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\OrdersFilters;
use App\Services\InvoiceService;
use App\Transformers\OrderTransformer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;

class OrdersController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * OrdersController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Get list of orders with filters
     *
     * @param OrdersFilters $filters
     * @return JsonResponse
     */
    public function index(OrdersFilters $filters)
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        $orders = Order::with(['product'])
            ->filter($filters)
            ->orderBy('id', 'desc')
            ->paginate(APIServiceProvider::ItemsPerPage);

        $transformedOrders = Fractal::create($orders->items(), new OrderTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($orders, $transformedOrders);
    }

    /**
     * Get order details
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

        $order = Order::with(['product'])
            ->findOrFail($id);

        $transformedOrder = Fractal::create($order, new OrderTransformer())
            ->parseIncludes(['product'])
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($transformedOrder);
    }

    /**
     * Store a new order
     *
     * @param StoreOrderRequest $request
     * @return JsonResponse
     */
    public function store(StoreOrderRequest $request)
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        $data = $request->validated();
        $data['status'] = OrderStatusEnum::PENDING->value;

        // Handle payment receipt upload
        if ($request->hasFile('payment_receipt')) {
            $data['payment_receipt'] = $request->file('payment_receipt')->store('orders/payment_receipts', 'public');
        }

        $order = Order::create($data);

        $order->load(['product']);

        // Generate PDF invoice
        $invoiceService = new InvoiceService();
        $pdfUrl = $invoiceService->generateOrderInvoice($order);

        $transformedOrder = Fractal::create($order, new OrderTransformer())
            ->parseIncludes(['product'])
            ->withResourceName('data')
            ->toArray();

        // Add PDF URL to response
        $transformedOrder['data']['pdf_url'] = $pdfUrl;

        return $this->responder->setStatusCode(201)->respond($transformedOrder);
    }
}

