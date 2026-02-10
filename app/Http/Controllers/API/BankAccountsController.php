<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\BankAccount;
use Illuminate\Http\JsonResponse;

class BankAccountsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * BankAccountsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * Get list of all bank accounts
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $bankAccounts = BankAccount::all();

        $data = $bankAccounts->map(function ($bankAccount) {
            return [
                'id' => $bankAccount->id,
                'name_en' => $bankAccount->name_en,
                'name_ar' => $bankAccount->name_ar,
                'icon' => $bankAccount->icon ? asset('storage/' . $bankAccount->icon) : null,
                'account_number' => $bankAccount->account_number,
            ];
        })->toArray();

        return $this->responder->respond(['data' => $data]);
    }
}
