<?php

use App\Models\AccountingAccount;
use App\Models\AccountingJournalDetail;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    public function up(): void
    {
        $licenseId = config('app.license_id');

        $find = fn (string $code) => AccountingAccount::where('license_id', $licenseId)
            ->where('account_code', $code)
            ->first();

        $induk   = $find('4-101-000');
        $tiket   = $find('4-101-001');
        $sponsor = $find('4-101-002');

        // Di database kosong / environment lain yang akunnya belum ada, lewati saja
        if (! $induk || ! $tiket || ! $sponsor) {
            Log::warning('Reklasifikasi pendapatan event dilewati: akun 4-101-000/001/002 tidak lengkap.');
            return;
        }

        DB::transaction(function () use ($induk, $tiket, $sponsor) {
            // Pendapatan tiket peserta
            AccountingJournalDetail::where('account_id', $induk->id)
                ->where('description', 'like', 'Pendapatan pendaftaran event%')
                ->update(['account_id' => $tiket->id]);

            // Pendapatan sponsor
            AccountingJournalDetail::where('account_id', $induk->id)
                ->where('description', 'SPONSOR')
                ->update(['account_id' => $sponsor->id]);

            $sisa = AccountingJournalDetail::where('account_id', $induk->id)->count();

            if ($sisa > 0) {
                Log::warning("Reklasifikasi pendapatan event: masih ada {$sisa} baris di 4-101-000, periksa manual.");
            }
        });
    }

    public function down(): void
    {
        // Sengaja kosong. Setelah dijalankan, baris di 4-101-001 dan 4-101-002
        // bercampur dengan posting baru yang benar, sehingga tidak bisa
        // dikembalikan dengan aman. Pulihkan dari backup bila perlu.
    }
};