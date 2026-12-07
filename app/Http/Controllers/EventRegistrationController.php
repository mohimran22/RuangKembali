<?php

namespace App\Http\Controllers;

use App\Services\VoucherService;
use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Transaction;
use App\Helpers\ActiveRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Notifications\EventRegistrationSuccessNotification;

class EventRegistrationController extends Controller
{
    // public function create(Event $event)
    // {
    //     abort_unless($event->is_published, 404);
    //     $registration = EventRegistration::where('event_id', $event->id)
    //         ->where('user_id', auth()->id())
    //         ->whereNotIn('status', ['cancelled'])
    //         ->latest()
    //         ->first();
    //     $transactionCode = $this->generateTransactionCode();
    //     $needsProfile = !$registration && ActiveRole::name() !== 'Super-Admin';
    //     $missingProfile = $needsProfile ? auth()->user()->missingProfileFields() : [];

    //     // di create()
    //     if ($missingProfile) {
    //         session(['return_after_profile' => url()->current()]);
    //     }
    //     $canGiveComplimentary = in_array(ActiveRole::name(), ['Super-Admin', 'Tim'], true);
    //     return view('events.register', compact(
    //         'event',
    //         'registration',
    //         'transactionCode',
    //         'missingProfile',
    //         'canGiveComplimentary'
    //     ));
    // }

public function create(Event $event)
{
    $canGiveComplimentary = in_array(ActiveRole::name(), ['Super-Admin', 'Tim'], true);

    abort_unless($event->is_published || $canGiveComplimentary, 404);

    $state = $event->registration_state;
    $registrationClosed = ! $state['open'];

    // Event yang sudah selesai tetap tertutup untuk semua jalur
    abort_if($event->end_at->isPast(), 404);

    if ($registrationClosed && ! $canGiveComplimentary) {
        return redirect()
            ->route('events.show', $event->event_code)
            ->with('error', $state['label'] . '. Pendaftaran untuk event ini sudah tidak bisa dilakukan.');
    }

    // ... registration, transactionCode, missingProfile, prefillVoucher sama seperti sebelumnya ...
    $registration = EventRegistration::where('event_id', $event->id)
        ->where('user_id', auth()->id())
        ->whereNotIn('status', ['cancelled'])
        ->latest()
        ->first();

    $transactionCode = $this->generateTransactionCode();
    $missingProfile = [];
    $raw = request()->query('voucher');
    $prefillVoucher = is_string($raw) ? strtoupper(trim($raw)) : '';
    $prefillVoucher = preg_match('/^[A-Z0-9\-]{1,50}$/', $prefillVoucher) ? $prefillVoucher : '';
    return view('events.register', compact(
        'event', 'registration', 'transactionCode', 'missingProfile',
        'canGiveComplimentary', 'prefillVoucher', 'registrationClosed'
    ));
}

    public function store(Request $request, Event $event)
    {
        $type = $request->input('registration_type', 'regular');
        $isComplimentary = in_array($type, ['sponsor', 'invitation'], true);

        // Sesuaikan dengan role/permission staf di aplikasimu
        abort_if(
            $isComplimentary && ! in_array(ActiveRole::name(), ['Super-Admin', 'Tim'], true),
            403
        );
        abort_unless($event->is_published || $isComplimentary, 404);
        if (! $isComplimentary) {
            if ($event->registration_open && now()->lt($event->registration_open)) {
                return back()->with('error', 'Pendaftaran event belum dibuka.');
            }

            if ($event->registration_close && now()->gt($event->registration_close)) {
                return back()->with('error', 'Pendaftaran event sudah ditutup.');
            }
        }
        $state = $event->registration_state;

        if (! $isComplimentary && ! $state['open']) {
            return back()->with('error', $state['label'] . '. Pendaftaran sudah tidak bisa dilakukan.');
        }

        $validated = $request->validate([
            'participants' => ['required', 'array', 'min:1'],
            'participants.*.user_id' => ['nullable', 'uuid', 'exists:users,id'],
            'participants.*.name' => ['nullable', 'string', 'max:255'],
            'participants.*.email' => ['nullable', 'email', 'max:255'],
            'participants.*.gender' => ['nullable', 'in:1,2'],
            'registration_type'  => ['nullable', 'in:regular,sponsor,invitation'],
            'complimentary_note' => ['nullable', 'string', 'max:255'],
            'payment_method'     => [
                ($event->event_type !== 'free' && ! $isComplimentary) ? 'required' : 'nullable',
                'in:transfer,gateway',
            ],
            'transaction_code' => ['nullable', 'string'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
        ]);
        $type = $validated['registration_type'] ?? 'regular';
        foreach ($validated['participants'] as $p) {
            $hasUserId = !empty($p['user_id']);
            $hasGuestInfo = !empty($p['name'])
                && !empty($p['gender'])
                && ($isComplimentary || !empty($p['email']));

            if (!$hasUserId && !$hasGuestInfo) {
                return back()->withInput()->with('error', 'Setiap peserta harus berupa user terdaftar, atau diisi nama, ' . ($isComplimentary ? '' : 'email, ') . 'dan jenis kelamin.');
            }
        }
        $userIds = array_values(array_filter(array_column($validated['participants'], 'user_id')));
        $guestEmails = array_values(array_filter(array_map(
            fn($p) => !empty($p['email']) ? strtolower($p['email']) : null,
            $validated['participants']
        )));

        if (count($userIds) !== count(array_unique($userIds))) {
            return back()->withInput()->with('error', 'Terdapat peserta yang sama dipilih lebih dari sekali.');
        }

        if (count($guestEmails) !== count(array_unique($guestEmails))) {
            return back()->withInput()->with('error', 'Terdapat email peserta manual yang sama, cek kembali.');
        }

        // $iAmRegistered = EventRegistration::where('event_id', $event->id)
        //     ->where('user_id', auth()->id())
        //     ->where('status', '!=', 'cancelled')
        //     ->exists();

        // if (! $isComplimentary
        //     && ActiveRole::name() !== 'Super-Admin'
        //     && !$iAmRegistered
        //     && !in_array(auth()->id(), $userIds)) {
        //     return back()->withInput()->with('error', 'Kamu wajib ikut sebagai salah satu peserta.');
        // }
        // (c) tepat setelah pengecekan "Kamu wajib ikut", sebelum DB::beginTransaction()
        // if (!empty($userIds)) {
        //     $incomplete = User::whereIn('id', $userIds)->get()
        //         ->reject(fn ($u) => $u->hasCompleteProfile());

        //     // Data pendaftar sendiri kurang: arahkan ke profil, lalu kembali ke sini
        //     if ($incomplete->contains('id', auth()->id())) {
        //         session(['return_after_profile' => route('events.register', $event->slug)]);

        //         return redirect()->route('member.profile')->with(
        //             'error',
        //             'Lengkapi data dirimu dulu: ' . implode(', ', auth()->user()->missingProfileFields()) . '.'
        //         );
        //     }

        //     // Data peserta lain kurang: tolak dan sebutkan siapa dan apa yang kurang
        //     if ($incomplete->isNotEmpty()) {
        //         $detail = $incomplete
        //             ->map(fn ($u) => $u->fullname . ' (belum mengisi: ' . implode(', ', $u->missingProfileFields()) . ')')
        //             ->implode('; ');

        //         return back()->withInput()->with(
        //             'error',
        //             "Data diri peserta berikut belum lengkap: {$detail}. Minta yang bersangkutan melengkapi profilnya terlebih dahulu."
        //         );
        //     }
        // }
        $totalParticipants = count($validated['participants']);
       
        $transactionCode = $request->transaction_code;

        if (!$transactionCode || Transaction::where('transaction_code', $transactionCode)->exists()) {
            $transactionCode = $this->generateTransactionCode();
        }
        $paidImmediately = $event->event_type === 'free' || $isComplimentary;

        // $pricePerParticipant = $paidImmediately ? 0 : $event->price;
        // $totalAmount = $pricePerParticipant * $totalParticipants;
        $voucherCode = trim((string) ($validated['voucher_code'] ?? ''));
        DB::beginTransaction();

        try {
            Event::whereKey($event->id)->lockForUpdate()->first();

            $alreadyRegistered = EventRegistration::where('event_id', $event->id)
                ->whereIn('user_id', $userIds)
                ->where('status', '!=', 'cancelled')
                ->with('user:id,fullname')
                ->get();

            if ($alreadyRegistered->isNotEmpty()) {
                DB::rollBack();
                $names = $alreadyRegistered->pluck('user.fullname')->implode(', ');
                return back()->withInput()->with('error', "Peserta berikut sudah terdaftar di event ini: {$names}");
            }
            $guestEmailsExisting = EventRegistration::where('event_id', $event->id)
                ->whereIn(DB::raw('LOWER(guest_email)'), $guestEmails)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($guestEmailsExisting) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Ada email peserta manual yang sudah terdaftar di event ini.');
            }
            if ($event->quota) {
                $registeredCount = EventRegistration::where('event_id', $event->id)
                    ->whereIn('status', ['pending', 'paid', 'attended'])
                    ->count();

                $remainingQuota = $event->quota - $registeredCount;

                if ($totalParticipants > $remainingQuota) {
                    DB::rollBack();
                    return back()->withInput()->with('error', "Kuota tersisa hanya {$remainingQuota} peserta, kamu mencoba mendaftarkan {$totalParticipants} peserta.");
                }
            }
                        // (c) di dalam try, sesudah pengecekan kuota event dan sebelum Transaction::create
            $listPrice = $paidImmediately ? 0.0 : (float) $event->price;

            $voucher = null;
            $discountPerTicket = 0.0;

            if ($voucherCode !== '' && ! $paidImmediately) {
                $res = VoucherService::resolve($voucherCode, $event, auth()->id(), $totalParticipants, lock: true);

                if ($res['error']) {
                    DB::rollBack();
                    return back()->withInput()->with('error', $res['error']);
                }

                $voucher = $res['voucher'];
                $discountPerTicket = $res['per_ticket_discount'];
            }

            $netPrice    = max(0, $listPrice - $discountPerTicket);
            $subtotal    = $listPrice * $totalParticipants;
            $totalAmount = $netPrice * $totalParticipants;

            // Voucher menutup seluruh harga: diperlakukan seperti tiket gratis
            $paidNow = $paidImmediately || ($voucher && $totalAmount <= 0);
            // 1. Buat transaksi induk
            $transaction = Transaction::create([
                'id' => (string) Str::uuid(),
                'transaction_code' => $transactionCode,
                'event_id' => $event->id,
                'registered_by' => auth()->id(),
                'total_amount'    => $totalAmount,
                'subtotal_amount' => $subtotal,
                'discount_amount' => $subtotal - $totalAmount,
                'voucher_id'      => $voucher?->id,
                'voucher_code'    => $voucher?->code,
                'payment_method'  => ($isComplimentary || $paidNow) ? null : $request->payment_method,
                'registration_type'  => $type,
                'complimentary_note' => $isComplimentary ? $request->complimentary_note : null,
                'status'          => $paidNow ? 'paid' : 'pending',
                'paid_at'         => $paidNow ? now() : null,
                'expires_at'      => $paidNow ? null : now()->addDay(),
            ]);

            // 2. Buat registrasi per peserta, link ke transaksi
            foreach ($validated['participants'] as $p) {
                $isGuest = empty($p['user_id']);
                EventRegistration::create([
                    'id' => (string) Str::uuid(),
                    'event_id' => $event->id,
                    'user_id' => $isGuest ? null : $p['user_id'],
                    'guest_name' => $isGuest ? $p['name'] : null,
                    'guest_email'  => $isGuest && !empty($p['email']) ? strtolower($p['email']) : null,
                    'registered_by' => auth()->id(),
                    'transaction_id' => $transaction->id,
                    'ticket_code' => $this->generateTicketCode(),
                    'price' => $netPrice,
                    'registered_at' => now(),
                    'guest_gender' => $isGuest ? (int) $p['gender'] : null,
                    'status' => $paidNow ? 'paid' : 'pending',
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->withInput()->with('error', 'Pendaftaran gagal diproses. Silakan coba lagi.');
        }
            try {
                $transaction->load(['event', 'registrations.user', 'registeredBy', 'voucher']);

                if ($transaction->registeredBy) {
                    $transaction->registeredBy->notify(
                        new EventRegistrationSuccessNotification($transaction)
                    );
                }
            } catch (\Throwable $mailError) {
                report($mailError);
            }
            if ($paidNow) {
                return redirect()
                    ->route('events.register', $event->slug)
                    ->with('success', $isComplimentary
                        ? 'Peserta ' . ($type === 'sponsor' ? 'sponsor' : 'undangan') . ' berhasil didaftarkan.'
                        : 'Pendaftaran event berhasil!');
            }

            // Arahkan ke menu Transaksi untuk upload bukti / lanjut bayar
            return redirect()
                ->route('transactions.show', $transaction->id)
                ->with('success', 'Pendaftaran berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    private function generateTransactionCode(): string
    {
        do {
            $code = 'TRX-' . strtoupper(Str::random(10));
        } while (Transaction::where('transaction_code', $code)->exists());

        return $code;
    }

    private function generateTicketCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (EventRegistration::where('ticket_code', $code)->exists());

        return $code;
    }

    public function checkVoucher(Request $request, Event $event)
{
    abort_unless($event->is_published, 404);

    $data = $request->validate([
        'code'         => ['required', 'string', 'max:50'],
        'participants' => ['nullable', 'integer', 'min:1', 'max:200'],
    ]);

    $res = VoucherService::resolve($data['code'], $event, auth()->id(), (int) ($data['participants'] ?? 1));

    if ($res['error']) {
        return response()->json(['valid' => false, 'message' => $res['error']], 422);
    }

    return response()->json([
        'valid'               => true,
        'message'             => 'Voucher berhasil diterapkan.',
        'per_ticket_discount' => $res['per_ticket_discount'],
        'net_price'           => $res['net_price'],
    ]);
}
}