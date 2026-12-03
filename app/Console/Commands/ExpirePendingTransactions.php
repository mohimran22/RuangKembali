<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpirePendingTransactions extends Command
{
    protected $signature = 'transactions:expire-pending';
    protected $description = 'Ubah transaksi pending yang melewati batas waktu menjadi expired';

public function handle(): int
{
    $count = 0;

    Transaction::whereIn('status', ['pending', 'rejected'])
        ->whereNotNull('expires_at')
        ->where('expires_at', '<=', now())
        ->chunkById(100, function ($transactions) use (&$count) {
            foreach ($transactions as $transaction) {
                DB::transaction(function () use ($transaction, &$count) {
                    $locked = Transaction::whereKey($transaction->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $locked || ! in_array($locked->status, ['pending', 'rejected'])) {
                        return;
                    }

                    $locked->update(['status' => 'expired']);
                    $locked->registrations()->update(['status' => 'cancelled']);
                    $count++;
                });
            }
        });

    $this->info("{$count} transaksi di-expire.");

    return self::SUCCESS;
}
}