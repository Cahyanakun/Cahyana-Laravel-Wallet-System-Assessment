<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Exception;

use App\Traits\WalletLogger;

class WalletService
{
    use WalletLogger;
    public function deposit(int $userId, float $amount, ?string $referenceId = null, ?string $description = null)
    {
        return DB::transaction(function () use ($userId, $amount, $referenceId, $description) {
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $userId],
                ['balance' => 0]
            );
            $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

            $balanceBefore = $wallet->balance;
            $balanceAfter = $balanceBefore + $amount;

            $wallet->balance = $balanceAfter;
            $wallet->save();

            $transaction = WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_id' => $referenceId,
                'description' => $description,
            ]);

            $this->logTransaction($transaction->type, [
                'transaction_id' => $transaction->id,
                'user_id' => $userId,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_id' => $referenceId,
            ]);

            return [
                'wallet' => $wallet,
                'transaction' => $transaction
            ];
        });
    }

    public function withdraw(int $userId, float $amount, ?string $referenceId = null, ?string $description = null)
    {
        return DB::transaction(function () use ($userId, $amount, $referenceId, $description) {
            $wallet = Wallet::where('user_id', $userId)->lockForUpdate()->first();

            if (!$wallet) {
                throw new Exception("Wallet not found for the user.");
            }

            if ($wallet->balance < $amount) {
                throw new Exception("Insufficient balance.");
            }

            $balanceBefore = $wallet->balance;
            $balanceAfter = $balanceBefore - $amount;

            $wallet->balance = $balanceAfter;
            $wallet->save();

            $transaction = WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'withdraw',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_id' => $referenceId,
                'description' => $description,
            ]);

            $this->logTransaction($transaction->type, [
                'transaction_id' => $transaction->id,
                'user_id' => $userId,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_id' => $referenceId,
            ]);

            return [
                'wallet' => $wallet,
                'transaction' => $transaction
            ];
        });
    }

    public function getBalance(int $userId)
    {
        $wallet = Wallet::where('user_id', $userId)->first();
        
        return $wallet ? $wallet->balance : 0.00;
    }
}
