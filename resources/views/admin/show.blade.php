@extends('tablar::page')

@section('content')

<div class="container-xl">

    <div class="page-header d-print-none mb-4">
        <h2>Detail Transaksi</h2>
        <div class="text-secondary">{{ $transaction->transaction_code }}</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="ti ti-circle-check me-2"></i>
            {{ session('success') }}
        </div>
    @endif
@if(session('error'))
      <div class="alert alert-danger">
          <i class="ti ti-alert-circle me-2"></i>
          {{ session('error') }}
      </div>
  @endif
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif
    <div class="row g-4">

        {{-- Ringkasan --}}
        <div class="col-lg-5">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ringkasan</h3>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <div class="text-secondary small">Event</div>
                        <div class="fw-semibold">{{ $transaction->event->name }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-secondary small">Pendaftar</div>
                        <div class="fw-semibold">
                            {{ $transaction->registeredBy?->fullname ?? $transaction->registeredBy?->name }}
                        </div>
                        <div class="text-secondary small">{{ $transaction->registeredBy?->email }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-secondary small">Jenis Pendaftaran / Pembayaran</div>
                        <div class="fw-semibold text-capitalize">
                            @if($transaction->registration_type === 'sponsor') Sponsor (gratis)
                            @elseif($transaction->registration_type === 'invitation') Undangan (gratis)
                            @else {{ $transaction->payment_method ?? '-' }}
                            @endif
                        </div>

                        @if($transaction->complimentary_note)
                            <div class="text-secondary small mt-1">
                                {{ $transaction->complimentary_note }}
                            </div>
                        @endif
                    </div>

                    <hr>

                    <div class="mb-2">
                        <div class="text-secondary small mb-2">
                            Daftar Peserta ({{ $transaction->registrations->count() }})
                        </div>

                        @foreach($transaction->registrations as $registration)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <div class="fw-semibold">
                                        {{ $registration->participant_name }}
                                        @if(!$registration->user_id)
                                            <span class="badge bg-orange-lt ms-1">Belum punya akun</span>
                                        @endif
                                    </div>
                                    <div class="text-secondary small">{{ $registration->participant_email }}</div>
                                    <div class="text-secondary small">{{ $registration->ticket_code }}</div>
                                </div>
                                <div class="text-secondary small">
                                    Rp {{ number_format($registration->price, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr>

@if($transaction->discount_amount > 0)
    <div class="d-flex justify-content-between text-secondary">
        <div>Subtotal</div>
        <div>Rp {{ number_format($transaction->subtotal_amount, 0, ',', '.') }}</div>
    </div>
    <div class="d-flex justify-content-between text-success">
        <div>Voucher <span class="badge bg-green-lt">{{ $transaction->voucher_code }}</span></div>
        <div>- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</div>
    </div>
    <hr>
@endif

<div class="d-flex justify-content-between">
    <div class="fw-bold">Total Harga</div>
    <div class="fs-3 fw-bold text-primary">
        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
    </div>
</div>

                </div>
            </div>

        </div>


        {{-- Bukti Transfer & Aksi --}}
        <div class="col-lg-7">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Verifikasi Pembayaran</h3>
                </div>

                <div class="card-body">

                            @if($transaction->display_status === 'paid')

                                <div class="alert alert-success">
                                    <div class="d-flex">
                                        <i class="ti ti-circle-check fs-2 me-3"></i>
                                        <div>
                                            <h3 class="alert-title">Sudah Disetujui</h3>
                                            <div class="text-secondary">
                                                Dikonfirmasi pada {{ $transaction->paid_at?->translatedFormat('d F Y, H:i') ?? '-' }} WIB.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @elseif($transaction->display_status === 'expired')

                                <div class="alert alert-secondary">
                                    <div class="d-flex">
                                        <i class="ti ti-clock-off fs-2 me-3"></i>
                                        <div>
                                            <h3 class="alert-title">Transaksi Kadaluarsa</h3>
                                            <div class="text-secondary">
                                                Batas waktu pembayaran
                                                @if($transaction->expires_at)
                                                    ({{ $transaction->expires_at->translatedFormat('d F Y, H:i') }} WIB)
                                                @endif
                                                sudah lewat. Upload bukti dan verifikasi tidak lagi tersedia. Silakan daftar ulang ke event ini.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @elseif($transaction->display_status === 'rejected')

                                <div class="alert alert-danger">
                                    <div class="d-flex">
                                        <i class="ti ti-alert-circle fs-2 me-3"></i>
                                        <div>
                                            <h3 class="alert-title">Ditolak</h3>
                                            @if($transaction->rejection_reason)
                                                <div class="text-secondary">Alasan: {{ $transaction->rejection_reason }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @include('transactions.upload-form')

                            @elseif($transaction->display_status === 'pending')

                                <div class="alert alert-warning">
                                    <i class="ti ti-clock me-2"></i>
                                    Bukti transfer belum diupload. Kamu bisa mengunggahnya atas nama peserta.
                                </div>

                                @include('transactions.upload-form')

                            @endif

                            @if($transaction->proof_of_payment)
                                <div class="mb-4">
                                    <div class="text-secondary small mb-2">Bukti Transfer</div>
                                        
                                        @php $isSuper = \App\Helpers\ActiveRole::name() === 'Super-Admin'; @endphp

                                        @if(!$proofExists)
                                            <div class="alert alert-danger mb-2">
                                                <i class="ti ti-file-off me-1"></i>
                                                Berkas bukti tidak ditemukan di penyimpanan server.
                                                @if($transaction->status === 'waiting_confirmation')
                                                    {{ $isSuper ? 'Ganti bukti di bawah, atau tolak transaksi.' : 'Transaksi tidak bisa disetujui, tolak agar pendaftar mengunggah ulang.' }}
                                                @endif
                                            </div>
                                        @elseif($proofBroken)
                                            <div class="alert alert-danger mb-2">
                                                <i class="ti ti-file-alert me-1"></i>
                                                Berkas bukti tidak valid atau rusak.
                                                @if($transaction->status === 'waiting_confirmation')
                                                    {{ $isSuper ? 'Ganti bukti di bawah, atau tolak transaksi.' : 'Transaksi tidak bisa disetujui, tolak agar pendaftar mengunggah ulang.' }}
                                                @else
                                                    Minta pendaftar mengirim ulang bukti pembayarannya.
                                                @endif
                                            </div>
                                        @else

                                        <a href="{{ asset('storage/' . $transaction->proof_of_payment) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $transaction->proof_of_payment) }}"
                                                alt="Bukti pembayaran"
                                                class="img-fluid rounded border"
                                                style="max-height: 400px;"
                                                onerror="this.replaceWith(Object.assign(document.createElement('div'), {className: 'alert alert-warning', textContent: 'Berkas ada di server, tetapi alamat gambarnya tidak bisa dibuka.'}))">
                                        </a>

                                        @if(!empty($proofInfo))
                                            <div class="text-secondary small mt-1">
                                                Ukuran berkas: {{ number_format($proofInfo['size']) }} byte · Tipe: {{ $proofInfo['mime'] }}
                                            </div>
                                        @endif

                                    @endif
                                    @if((!$proofExists || $proofBroken) && $transaction->status === 'waiting_confirmation' && \App\Helpers\ActiveRole::name() === 'Super-Admin')
                                        <form action="{{ route('admin.transactions.replace-proof', $transaction->id) }}"
                                            method="POST" enctype="multipart/form-data"
                                            class="border rounded p-3 mb-3 bg-light">
                                            @csrf
                                            <div class="fw-semibold mb-2"><i class="ti ti-edit me-1"></i> Ganti bukti pembayaran</div>

                                            <input type="file" name="proof_of_payment" accept="image/png,image/jpeg,image/webp"
                                                class="form-control mb-2" required>

                                            <input type="text" name="replace_note" class="form-control mb-2"
                                                placeholder="Alasan, mis. bukti dikirim pendaftar via WhatsApp" maxlength="255" required>

                                            <button class="btn btn-primary btn-sm">
                                                <i class="ti ti-upload me-1"></i> Simpan bukti baru
                                            </button>
                                        </form>
                                    @endif
                                    @if($transaction->proofUploader)
                                        <div class="text-secondary small mt-2">
                                            Diunggah oleh {{ $transaction->proofUploader->fullname }}
                                            @if($transaction->proof_uploaded_by !== $transaction->registered_by)
                                                <span class="badge bg-orange-lt ms-1">Atas nama peserta</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif


                            @if($transaction->status === 'waiting_confirmation')

                                @unless($canApprove)
                                    <div class="alert alert-warning mb-3">
                                        <i class="ti ti-alert-triangle me-2"></i>
                                        Transaksi ini kamu daftarkan atau buktinya kamu unggah sendiri, jadi harus disetujui oleh staf lain.
                                        Kamu tetap bisa menolaknya.
                                    </div>
                                @endunless
                        
                                <div class="row g-2">
                                    <div class="col-6">
                                        <form action="{{ route('admin.transactions.approve', $transaction->id) }}" method="POST">
                                            @csrf

                                            <button type="submit" class="btn btn-success w-100"
                                                @disabled(!$canApprove || !$proofExists || $proofBroken)>
                                                <i class="ti ti-check me-1"></i>
                                                Setujui (Lunas)
                                            </button>
                                        </form>
                                    </div>

                                    <div class="col-6">
                                        <button type="button" class="btn btn-danger w-100"
                                                data-bs-toggle="modal" data-bs-target="#rejectModal">
                                            <i class="ti ti-x me-1"></i>
                                            Tolak
                                        </button>
                                    </div>
                                </div>

                                <div class="modal fade" id="rejectModal" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">

                                            <form action="{{ route('admin.transactions.reject', $transaction->id) }}"
                                                method="POST">
                                                @csrf

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Tolak Bukti Transfer</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <label class="form-label">Alasan Penolakan (opsional)</label>
                                                    <textarea name="rejection_reason"
                                                            class="form-control"
                                                            rows="3"
                                                            placeholder="Contoh: Nominal transfer tidak sesuai"></textarea>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-link" data-bs-dismiss="modal">
                                                        Batal
                                                    </button>
                                                    <button type="submit" class="btn btn-danger">
                                                        Tolak Transaksi
                                                    </button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>
                                </div>

                            @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection