<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Helpers\ActiveRole;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    private function canManage(): bool
{
    return in_array(ActiveRole::name(), ['Super-Admin', 'Tim'], true);
}
    public function download(Event $event, Request $request)
    {
        $event->load('certificate');

        $query = $event->registrations()->where('status', 'attended');

        if ($request->filled('registration')) {
            // Hanya admin/tim yang boleh membuka sertifikat peserta lain
            abort_unless($this->canManage(), 403);

            $registration = $query->findOrFail($request->input('registration'));
        } else {
            $registration = $query
                ->where('user_id', $request->user()->id)
                ->firstOrFail();
        }

        return $this->render($event, $registration, $request);
    }

    public function verify(string $code)
    {
        $registration = EventRegistration::with('event')
            ->where('certificate_code', $code)
            ->where('status', 'attended')
            ->firstOrFail();

        return view('certificates.verify', [
            'name'  => $registration->participant_name,
            'event' => $registration->event,
        ]);
    }

    public function publicDownload(EventRegistration $registration, Request $request)
{
    $event = $registration->event()->with('certificate')->firstOrFail();

    return $this->render($event, $registration, $request);
}

private function render(Event $event, EventRegistration $registration, Request $request)
{
    abort_unless($registration->status === 'attended', 404);

    $registration->setRelation('event', $event);
    abort_unless($registration->canDownloadCertificate(), 403, 'Sertifikat belum tersedia.');

        $cert = $event->certificate;
        $path = storage_path('app/public/' . $cert->template);
        abort_unless(is_file($path), 404, 'Desain sertifikat tidak ditemukan.');
        $backPath = null;
        if ($cert->back_template) {
            $candidate = storage_path('app/public/' . $cert->back_template);
            $backPath = is_file($candidate) ? $candidate : null;
        }
        if (! $registration->certificate_code) {
            do {
                $code = Str::upper(Str::random(10));
            } while (EventRegistration::where('certificate_code', $code)->exists());

            $registration->update(['certificate_code' => $code]);
            $registration->refresh();
        }

        // Ukuran halaman mengikuti rasio gambar desain
        [$px, $py] = getimagesize($path);
        $w = 842;                                   // lebar A4 landscape (pt)
        $h = (int) round($w * $py / $px);

        // Nama panjang: kecilkan huruf otomatis
        $name = $registration->participant_name;
        $size = (int) ($cert->name_size ?? 40);
        if (mb_strlen($name) > 25) {
            $size = max(16, (int) round($size * 25 / mb_strlen($name)));
        }

        $pdf = Pdf::loadView('certificates.template', [
            'path'     => $path,
            'backPath' => $backPath,
            'w'        => $w,
            'h'        => $h,
            'name'     => $name,
            'size'     => $size,
            'left'     => $w * ((int) ($cert->name_left ?? 0)) / 100,
            'boxW'     => $w * ((int) ($cert->name_width ?? 100)) / 100,
            'color'    => $cert->name_color ?? '#000000',
            'top'      => $h * ((int) ($cert->name_top ?? 50)) / 100,
            'code'     => $registration->certificate_code,
            'verify'   => route('certificates.verify', $registration->certificate_code),
        ])->setPaper([0, 0, $w, $h]);

        $filename = 'sertifikat-' . $event->slug . '.pdf';

        return $request->boolean('unduh')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
}
}