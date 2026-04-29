<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;

trait WalletLogger
{
    /**
     * Log a wallet transaction for audit purposes.
     *
     * @param string $type
     * @param array $data
     * @return void
     */
    public function logTransaction(string $type, array $data): void
    {
        $context = array_merge($data, [
            'timestamp' => now()->toDateTimeString(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        Log::channel('wallet')->info("Wallet Transaction: {$type}", $context);
    }
}
