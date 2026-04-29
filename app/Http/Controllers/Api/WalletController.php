<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WalletRequest;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Exception;

class WalletController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function deposit(WalletRequest $request)
    {
        try {
            $data = $this->walletService->deposit(
                $request->user_id,
                $request->amount,
                $request->reference_id,
                $request->description
            );

            return $this->success($data, 'Deposit successful.');
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 400);
        }
    }

    public function withdraw(WalletRequest $request)
    {
        try {
            $data = $this->walletService->withdraw(
                $request->user_id,
                $request->amount,
                $request->reference_id,
                $request->description
            );

            return $this->success($data, 'Withdrawal successful.');
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 400);
        }
    }

    public function getBalance(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        try {
            $balance = $this->walletService->getBalance($request->user_id);
            
            return $this->success(['balance' => $balance], 'Balance retrieved successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 400);
        }
    }
}
