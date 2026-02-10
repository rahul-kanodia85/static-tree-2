<?php

namespace App\Http\Controllers\API;

use App\Enums\DonationTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreDonationRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Donation;
use App\Models\Setting;
use App\Providers\APIServiceProvider;
use App\Services\Filters\Elements\DonationsFilters;
use App\Services\InvoiceService;
use App\Transformers\DonationTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\Fractal\Fractal;

class DonationsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * DonationsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Get list of donations with filters
     *
     * @param DonationsFilters $filters
     * @return JsonResponse
     */
    public function index(DonationsFilters $filters)
    {
        // Check feature flag
        if (!config('features.donation-store-feature', false)) {
            return $this->responder->respondWithError(
                __('aks.donation_feature_not_enabled'),
                403
            );
        }

        // Get authenticated user's donations
        $donations = Donation::where('member_id', Auth::guard('api')->id())
            ->with(['donationType', 'member'])
            ->filter($filters)
            ->orderBy('id', 'desc')
            ->paginate(APIServiceProvider::ItemsPerPage);

        $transformedDonations = Fractal::create($donations->items(), new DonationTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($donations, $transformedDonations);
    }

    /**
     * Get donation details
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

        $donation = Donation::where('member_id', Auth::guard('api')->id())
            ->with(['donationType', 'member', 'subscribers.city', 'subscribers.branch'])
            ->findOrFail($id);

        $transformedDonation = Fractal::create($donation, new DonationTransformer())
            ->parseIncludes(['member', 'donation_type', 'subscribers'])
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respond($transformedDonation);
    }

    /**
     * Store a new donation
     *
     * @param StoreDonationRequest $request
     * @return JsonResponse
     */
    public function store(StoreDonationRequest $request)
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
            $data = $request->validated();
            $totalAmount = 0;

            // Get donation type to determine the type
            $donationType = \App\Models\DonationType::findOrFail($data['donation_type_id']);
            $type = $donationType->type;

            // Calculate total amount based on donation type
            if ($type === DonationTypeEnum::DONATION->value) {
                // For donation type: either number_of_shares OR fixed_amount
                $numberOfShares = $data['number_of_shares'] ?? null;
                $fixedAmount = $data['fixed_amount'] ?? null;

                if (!is_null($numberOfShares)) {
                    // Get share price from settings
                    $sharePriceSetting = Setting::where('key', 'donation_share_price')->first();
                    $sharePrice = $sharePriceSetting ? (float) $sharePriceSetting->value : 20; // Default to 20
                    $totalAmount = $numberOfShares * $sharePrice;
                } else {
                    $totalAmount = $fixedAmount;
                }
            } elseif ($type === DonationTypeEnum::SUBSCRIPTION->value) {
                // For subscription type: number_of_months is required
                $numberOfMonths = $data['number_of_months'] ?? null;
                
                if (is_null($numberOfMonths)) {
                    throw new \Exception(__('aks.number_of_months_required_for_subscription'));
                }

                // Get monthly price from settings
                $monthlyPriceSetting = Setting::where('key', 'donation_monthly_price')->first();
                $monthlyPrice = $monthlyPriceSetting ? (float) $monthlyPriceSetting->value : 50; // Default to 50
                $totalAmount = $numberOfMonths * $monthlyPrice;
            }

            // Handle payment receipt upload
            $paymentReceiptPath = null;
            if ($request->hasFile('payment_receipt')) {
                $paymentReceiptPath = $request->file('payment_receipt')->store('donations/payment_receipts', 'public');
            }

            // Create donation record
            $donation = Donation::create([
                'member_id' => Auth::guard('api')->id(),
                'donation_type_id' => $data['donation_type_id'],
                'type' => $type,
                'number_of_shares' => $data['number_of_shares'] ?? null,
                'number_of_months' => $data['number_of_months'] ?? null,
                'fixed_amount' => $data['fixed_amount'] ?? null,
                'notes' => $data['notes'] ?? null,
                'total_amount' => $totalAmount,
                'payment_receipt' => $paymentReceiptPath,
            ]);

            // Create subscribers if subscription type
            if ($type === DonationTypeEnum::SUBSCRIPTION->value && isset($data['subscribers'])) {
                foreach ($data['subscribers'] as $subscriberData) {
                    $donation->subscribers()->create([
                        'name' => $subscriberData['name'],
                        'phone' => $subscriberData['phone'],
                        'city_id' => $subscriberData['city_id'],
                        'branch_id' => $subscriberData['branch_id'],
                    ]);
                }
            }

            DB::commit();

            // Reload donation with relationships for response
            $donation->load(['donationType', 'member', 'subscribers.city', 'subscribers.branch']);

            // Generate PDF invoice
            $invoiceService = new InvoiceService();
            $pdfUrl = $invoiceService->generateDonationInvoice($donation);

            // Build response data
            $responseData = [
                'id' => $donation->id,
                'type' => $donation->type,
                'donation_type_id' => $donation->donation_type_id,
                'number_of_shares' => $donation->number_of_shares,
                'number_of_months' => $donation->number_of_months,
                'fixed_amount' => $donation->fixed_amount,
                'total_amount' => $donation->total_amount,
                'notes' => $donation->notes,
                'payment_receipt' => $donation->payment_receipt ? Storage::disk('public')->url($donation->payment_receipt) : null,
                'created_at' => $donation->created_at,
                'pdf_url' => $pdfUrl,
            ];

            // Include subscribers if subscription type
            if ($type === DonationTypeEnum::SUBSCRIPTION->value && $donation->subscribers->isNotEmpty()) {
                $responseData['subscribers'] = $donation->subscribers->map(function ($subscriber) {
                    return [
                        'id' => $subscriber->id,
                        'name' => $subscriber->name,
                        'phone' => $subscriber->phone,
                        'city_id' => $subscriber->city_id,
                        'city_name' => $subscriber->city ? $subscriber->city->name : null,
                        'branch_id' => $subscriber->branch_id,
                        'branch_name' => $subscriber->branch ? $subscriber->branch->name : null,
                        'created_at' => $subscriber->created_at,
                    ];
                })->toArray();
            }

            return $this->responder->respond([
                'data' => $responseData
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Donation creation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $request->all(),
            ]);
            return $this->responder->respondWithError(
                __('aks.failed_to_create_donation') . ' ' . (config('app.debug') ? $e->getMessage() : ''),
                500
            );
        }
    }
}

