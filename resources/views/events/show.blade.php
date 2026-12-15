@extends('tablar::page')

@section('content')

<div class="container-xl">
    <div class="page-header d-print-none mb-4">
        <div class="row align-items-center">

            <div class="col">
                <div class="d-flex align-items-center gap-3">

                    <a href="{{ route('events.index') }}"
                       class="btn btn-icon btn-secondary"
                       title="Kembali">
                        <i class="ti ti-arrow-left"></i>
                    </a>

                    <div>
                        <h2 class="mb-1">
                            Detail Event
                        </h2>
                    </div>

                </div>
            </div>

            <div class="col-auto">
                <div class="btn-list">
                    {{-- @if($canCert)
                        <a href="{{ route('events.certificate', $event->slug) }}" class="btn btn-success">
                            <i class="ti ti-certificate me-1"></i>
                            Unduh E-Certificate
                        </a>
                    @endif --}}
                    <div class="d-none d-md-block">
                    @unless($event->end_at->isPast())
                        @include('events.partials.register_button', ['class' => 'btn btn-primary'])
                    @endunless
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success">
            <i class="ti ti-circle-check me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-warning">
            <i class="ti ti-alert-triangle me-2"></i>{{ session('error') }}
        </div>
    @endif
    <div class="event-tabs-wrapper">
        <ul class="nav nav-tabs mb-4" id="eventDetailTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active"
                        id="detail-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#detail-pane"
                        type="button"
                        role="tab"
                        aria-controls="detail-pane"
                        aria-selected="true">
                    <i class="ti ti-info-circle me-1"></i>
                    Detail Event
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                        id="rundown-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#rundown-pane"
                        type="button"
                        role="tab"
                        aria-controls="rundown-pane"
                        aria-selected="false">
                    <i class="ti ti-list-details me-1"></i>
                    Rundown
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                        id="sponsorship-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#sponsorship-pane"
                        type="button"
                        role="tab"
                        aria-controls="sponsorship-pane"
                        aria-selected="false">

                    <i class="ti ti-heart-handshake me-1"></i>
                    Sponsorship / Dukungan

                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                        id="participants-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#participants-pane"
                        type="button"
                        role="tab"
                        aria-controls="participants-pane"
                        aria-selected="false">

                    <i class="ti ti-users me-1"></i>
                    Daftar Peserta

                </button>
            </li>
        </ul>
    </div>
    <div class="tab-content" id="eventDetailTabsContent">

        <div class="tab-pane fade show active"
            id="detail-pane"
            role="tabpanel"
            aria-labelledby="detail-tab"
            tabindex="0">

            <div class="row g-4 mb-4">

                <div class="col-lg-8">

                    <div class="card event-hero-card">

                        {{-- Poster --}}
                        <div class="event-poster-wrapper">

                            @if($event->poster)

                                <img src="{{ asset('storage/' . $event->poster) }}"
                                    alt="{{ $event->name }}"
                                    class="event-poster">

                            @else

                                <div class="event-poster-placeholder">
                                    <i class="ti ti-photo"></i>
                                    <span>Tidak ada poster</span>
                                </div>

                            @endif

                        </div>

                        <div class="card-body">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">

                                @if($event->category)
                                    <span class="badge bg-primary-lt">
                                        <i class="ti ti-category me-1"></i>
                                        {{ $event->category->name }}
                                    </span>
                                @endif

                                @if($event->event_type === 'free')

                                    <span class="badge bg-success-lt">
                                        <i class="ti ti-gift me-1"></i>
                                        Gratis
                                    </span>

                                @else

                                    <span class="badge bg-warning-lt">
                                        <i class="ti ti-ticket me-1"></i>
                                        Berbayar
                                    </span>

                                @endif
                                @if(\App\Helpers\ActiveRole::hasPermission('ubah data event'))
                                    <div class="dropdown ms-auto">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown">
                                            <i class="ti ti-dots-vertical"></i>
                                            <span class="ms-1">Aksi</span>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('events.edit', $event->slug) }}" class="dropdown-item">
                                                <i class="ti ti-edit me-2"></i> Ubah data Event
                                            </a>
                                            <button type="button" class="dropdown-item text-danger" onclick="confirmDelete()">
                                                <i class="ti ti-trash me-2"></i> Hapus Event
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <h1 class="event-title">
                                {{ $event->name }}
                            </h1>


                            {{-- Event Code --}}
                            <div class="text-secondary mb-4">
                                <i class="ti ti-hash me-1"></i>
                                {{ $event->event_code }}
                            </div>

                            @if($event->description)

                                <div class="event-description">
                                    {!! nl2br(e($event->description)) !!}
                                </div>

                            @else

                                <div class="text-secondary fst-italic">
                                    Belum ada deskripsi event.
                                </div>

                            @endif
                            <div class="row g-3 mt-4">
                                <div class="col-sm-6">

                                    <div class="event-stat-card">

                                        <div class="event-stat-icon">
                                            Rp
                                        </div>

                                        <div>
                                            <div class="event-stat-label">
                                                Harga Tiket
                                            </div>

                                            <div class="event-stat-value">

                                                @if($event->event_type === 'free')

                                                    Gratis

                                                @else

                                                    {{ number_format($event->price ?? 0, 0, ',', '.') }}

                                                @endif

                                            </div>
                                        </div>

                                    </div>

                                </div>


                                {{-- Quota --}}
                                <div class="col-sm-6">

                                    <div class="event-stat-card">

                                        <div class="event-stat-icon">
                                            <i class="ti ti-users"></i>
                                        </div>

                                        <div>
                                            <div class="event-stat-label">
                                                Kuota Peserta
                                            </div>

                                            <div class="event-stat-value">

                                                @if($event->quota)
                                                    {{ number_format($event->quota) }} Peserta
                                                @else
                                                    Tidak Terbatas
                                                @endif

                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>
                            <div class="event-location-card mt-3 mb-4">

                                <div class="event-stat-icon">
                                    <i class="ti ti-map-pin"></i>
                                </div>

                                <div class="flex-grow-1">
                                    <div class="event-stat-label">
                                        Lokasi
                                    </div>

                                    <div class="event-location-value">
                                        {{ $event->location ?: 'Lokasi belum ditentukan' }}
                                    </div>
                                </div>

                                @if ($event->google_maps_url)
                                    <a href="{{ $event->google_maps_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="event-location-arrow"
                                    aria-label="Buka lokasi di Google Maps">
                                        <i class="ti ti-arrow-right"></i>
                                    </a>
                                @endif

                            </div>
                            @if($event->thumbnail)

                                <div class="card mb-4">

                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="ti ti-photo me-2"></i>
                                            Media
                                        </h3>
                                    </div>
                                    <div class="card-body">

                                        <img src="{{ Storage::url($event->thumbnail) }}"
                                            alt="{{ $event->name }}"
                                            class="event-thumbnail">

                                    </div>

                                </div>

                            @endif

                            <div class="card mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="ti ti-help-circle me-2"></i>
                                        FAQ
                                    </h3>
                                </div>

                                <div class="card-body">

                                    @if($event->faqs && $event->faqs->count())

                                        <div class="accordion" id="eventFaqAccordion">

                                            @foreach($event->faqs as $index => $faq)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="faq-heading-{{ $index }}">
                                                        <button
                                                            class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}"
                                                            type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#faq-collapse-{{ $index }}"
                                                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                                            aria-controls="faq-collapse-{{ $index }}"
                                                        >
                                                            {{ $faq->question }}
                                                        </button>
                                                    </h2>

                                                    <div
                                                        id="faq-collapse-{{ $index }}"
                                                        class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                                        aria-labelledby="faq-heading-{{ $index }}"
                                                        data-bs-parent="#eventFaqAccordion"
                                                    >
                                                        <div class="accordion-body">
                                                            {!! nl2br(e($faq->answer)) !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach

                                        </div>

                                    @else

                                        <div class="event-gallery-empty">
                                            <i class="ti ti-help-circle-off"></i>

                                            <div class="fw-semibold mt-2">
                                                Belum ada FAQ
                                            </div>

                                            <div class="text-secondary small">
                                                FAQ untuk event ini belum ditambahkan.
                                            </div>
                                        </div>

                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    {{-- Status --}}
                    <div class="card mb-4">

                        <div class="card-header">
                            <h3 class="card-title">
                                Status Event
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <span class="text-secondary">
                                    Publikasi
                                </span>

                                @if($event->is_published)

                                    <span class="badge bg-success-lt">
                                        <i class="ti ti-circle-check me-1"></i>
                                        Published
                                    </span>

                                @else

                                    <span class="badge bg-secondary-lt">
                                        <i class="ti ti-eye-off me-1"></i>
                                        Belum Publish
                                    </span>

                                @endif

                            </div>


                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <span class="text-secondary">
                                    Jenis Event
                                </span>

                                @if($event->event_type === 'free')

                                    <span class="badge bg-success-lt">
                                        Gratis
                                    </span>

                                @else

                                    <span class="badge bg-warning-lt">
                                        Berbayar
                                    </span>

                                @endif

                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <span class="text-secondary">
                                    Audience
                                </span>

                                <span class="fw-semibold">
                                    @switch($event->audience_type)

                                        @case('public')
                                            Umum
                                            @break

                                        @case('gender')
                                            Berdasarkan Gender
                                            @break

                                        @case('age')
                                            Berdasarkan Usia
                                            @break

                                        @default
                                            -
                                    @endswitch
                                </span>

                            </div>

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="text-secondary">
                                    E-Certificate
                                </span>

                                @if($event->certificate)
                                    <span class="badge bg-success-lt">
                                        <i class="ti ti-certificate me-1"></i>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-secondary-lt">
                                        Tidak tersedia
                                    </span>
                                @endif

                            </div>

                        </div>

                    </div>
                    {{-- Registration --}}
                    <div class="card mb-4">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-calendar-event me-2"></i>
                                Registrasi
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="event-timeline">

                                <div class="event-timeline-item">

                                    <div class="event-timeline-icon">
                                        <i class="ti ti-calendar-plus"></i>
                                    </div>

                                    <div>

                                        <div class="text-secondary small">
                                            Registrasi Dibuka
                                        </div>

                                        <div class="fw-semibold">
                                            @if($event->registration_open)
                                                {{ $event->registration_open->translatedFormat('d F Y') }}
                                            @else
                                                -
                                            @endif
                                        </div>

                                    </div>

                                </div>

                                <div class="event-timeline-item">

                                    <div class="event-timeline-icon">
                                        <i class="ti ti-calendar-x"></i>
                                    </div>

                                    <div>

                                        <div class="text-secondary small">
                                            Registrasi Ditutup
                                        </div>

                                        <div class="fw-semibold">
                                            @if($event->registration_close)
                                                {{ $event->registration_close->translatedFormat('d F Y') }}
                                            @else
                                                -
                                            @endif
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Schedule --}}
                    <div class="card mb-4">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-clock me-2"></i>
                                Jadwal Event
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <div class="text-secondary small mb-1">
                                    Mulai
                                </div>

                                <div class="fw-semibold">
                                    {{ $event->start_at->translatedFormat('d F Y') }}
                                </div>

                                <div class="text-secondary">
                                    {{ $event->start_at->format('H:i') }} WIB
                                </div>

                            </div>

                            <div>

                                <div class="text-secondary small mb-1">
                                    Selesai
                                </div>

                                <div class="fw-semibold">
                                    {{ $event->end_at->translatedFormat('d F Y') }}
                                </div>

                                <div class="text-secondary">
                                    {{ $event->end_at->format('H:i') }} WIB
                                </div>

                            </div>

                        </div>

                    </div>
                    @if($event->speakers->count())

                        <div class="card mb-4">

                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="ti ti-microphone-2 me-2"></i>
                                    Pembicara
                                </h3>
                            </div>

                            <div class="card-body">

                                <div class="d-flex flex-wrap gap-3">

                                    @foreach($event->speakers as $speaker)

                                        <div class="event-speaker-item">

                                            <div class="event-speaker-avatar">
                                                @if($speaker->photo)
                                                    <img src="{{ asset('storage/'.$speaker->photo) }}"
                                                        alt="{{ $speaker->fullname }}">
                                                @else
                                                    <i class="ti ti-user"></i>
                                                @endif
                                            </div>

                                            <div class="fw-semibold">
                                                {{ $speaker->fullname }}
                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                    @endif

                    {{-- Materi Event --}}
                    <div class="card mb-4">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-file-text me-2"></i>
                                Materi Event
                            </h3>
                        </div>

                        <div class="card-body">

                            @if($canViewMaterials)

                                @if($event->materials->count())

                                    <div class="list-group list-group-flush">

                                        @foreach($event->materials as $material)

                                            @php
                                                $ext = strtolower(pathinfo($material->file, PATHINFO_EXTENSION));
                                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                $fileUrl = route('events.materials.show', [$event, $material]);
                                            @endphp

                                            <div class="list-group-item px-0">
                                                <div class="d-flex align-items-center gap-3">

                                                    @if($isImage)
                                                        <a href="{{ $fileUrl }}" target="_blank" class="flex-shrink-0">
                                                            <img src="{{ $fileUrl }}"
                                                                alt="{{ $material->title }}"
                                                                class="rounded"
                                                                style="width:48px;height:48px;object-fit:cover;"
                                                                loading="lazy">
                                                        </a>
                                                    @else
                                                        <span class="avatar bg-red-lt flex-shrink-0">
                                                            <i class="ti ti-file-type-pdf fs-2"></i>
                                                        </span>
                                                    @endif

                                                    <div class="flex-fill text-truncate">
                                                        <div class="fw-semibold text-truncate">
                                                            {{ $material->title ?? basename($material->file) }}
                                                        </div>
                                                        <div class="text-secondary small text-uppercase">
                                                            {{ $ext }}
                                                        </div>
                                                    </div>

                                                    <div class="btn-list flex-nowrap">
                                                        <a href="{{ $fileUrl }}" target="_blank"
                                                            class="btn btn-icon btn-sm" title="Lihat">
                                                            <i class="ti ti-eye"></i>
                                                        </a>
                                                        <a href="{{ route('events.materials.show', [$event, $material, 'download' => 1]) }}"
                                                            class="btn btn-icon btn-sm" title="Unduh">
                                                            <i class="ti ti-download"></i>
                                                        </a>
                                                    </div>

                                                </div>
                                            </div>

                                        @endforeach

                                    </div>

                                @else

                                    {{-- Empty State --}}
                                    <div class="event-gallery-empty">
                                        <i class="ti ti-file-off"></i>
                                        <div class="fw-semibold mt-2">Belum ada materi</div>
                                        <div class="text-secondary small">
                                            Belum ada materi (PDF/gambar) untuk event ini.
                                        </div>
                                    </div>

                                @endif

                            @elseif($event->materials->count())

                                {{-- Terkunci: bukan peserta / belum lunas --}}
                                <div class="event-gallery-empty">
                                    <i class="ti ti-lock"></i>
                                    <div class="fw-semibold mt-2">Materi khusus peserta</div>
                                    <div class="text-secondary small">
                                        Materi dapat diakses setelah kamu terdaftar di event ini.
                                    </div>
                                </div>

                            @else

                                {{-- Empty State --}}
                                <div class="event-gallery-empty">
                                    <i class="ti ti-file-off"></i>
                                    <div class="fw-semibold mt-2">Belum ada materi</div>
                                    <div class="text-secondary small">
                                        Belum ada materi (PDF/gambar) untuk event ini.
                                    </div>
                                </div>

                            @endif

                        </div>
                    </div>

                    <div class="card mb-4">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-photo me-2"></i>
                                Galeri Event
                            </h3>
                        </div>

                        <div class="card-body">

                            @if($event->galleries->count())

                                <div class="event-gallery-scroll">

                                    @foreach($event->galleries as $gallery)

                                        <div class="event-gallery-item">

                                            <img src="{{ Storage::url($gallery->image) }}"
                                                alt="{{ $gallery->caption ?? $event->name }}"
                                                class="event-gallery-image"
                                                loading="lazy">

                                            @if($gallery->caption)

                                                <div class="event-gallery-caption">
                                                    {{ $gallery->caption }}
                                                </div>

                                            @endif

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                {{-- Empty State --}}
                                <div class="event-gallery-empty">

                                    <i class="ti ti-photo-off"></i>

                                    <div class="fw-semibold mt-2">
                                        Belum ada galeri
                                    </div>

                                    <div class="text-secondary small">
                                        Belum ada foto dokumentasi event.
                                    </div>

                                </div>

                            @endif

                        </div>

                    </div>

                        @if($event->youtubeLinks->count())

                            <div class="card mb-4">

                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="ti ti-brand-youtube me-2"></i>
                                        Video Event
                                    </h3>
                                </div>

                                <div class="card-body">

                                    <div class="event-video-scroll">

                                        @foreach($event->youtubeLinks as $link)

                                            <div class="event-video-item">

                                                <div class="event-video-wrapper">

                                                    @if($link->embed_url)
                                                        <iframe
                                                            src="{{ $link->embed_url }}"
                                                            title="{{ $link->title ?? $event->name }}"
                                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                            referrerpolicy="strict-origin-when-cross-origin"
                                                            allowfullscreen>
                                                        </iframe>
                                                    @endif

                                                </div>

                                                @if($link->title)
                                                    <div class="event-video-title">
                                                        {{ $link->title }}
                                                    </div>
                                                @endif

                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        @endif
                </div>

            </div>

        </div>

        <div class="tab-pane fade"
            id="rundown-pane"
            role="tabpanel"
            aria-labelledby="rundown-tab"
            tabindex="0">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="ti ti-list-details me-2"></i>
                        Rundown Acara {{ $event->name }}
                    </h3>
                </div>

                <div class="card-body">

                    @if($event->rundowns && $event->rundowns->count())

                        @php
                            $groupedRundowns = $event->rundowns
                                ->sortBy([
                                    ['rundown_date', 'asc'],
                                    ['sort_order', 'asc'],
                                    ['start_time', 'asc'],
                                ])
                                ->groupBy(function ($item) {
                                    return \Carbon\Carbon::parse($item->rundown_date)->format('Y-m-d');
                                });
                        @endphp

                        @foreach($groupedRundowns as $date => $items)

                            @if($groupedRundowns->count() > 1)
                                <div class="text-secondary small text-uppercase fw-semibold mb-2 mt-4">
                                    {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                                </div>
                            @endif

                            <div class="event-timeline">

                                @foreach($items as $rundown)

                                    <div class="event-timeline-item">

                                        <div class="event-timeline-icon">
                                            <i class="ti ti-clock"></i>
                                        </div>

                                        <div>

                                            <div class="text-secondary small">
                                                {{ \Carbon\Carbon::parse($rundown->start_time)->format('H:i') }}
                                                @if($rundown->end_time)
                                                    - {{ \Carbon\Carbon::parse($rundown->end_time)->format('H:i') }}
                                                @endif
                                                WIB
                                            </div>

                                            <div class="fw-semibold">
                                                {{ $rundown->activity }}
                                            </div>

                                            @if($rundown->description)
                                                <div class="text-secondary small mt-1">
                                                    {{ $rundown->description }}
                                                </div>
                                            @endif

                                            <div class="d-flex flex-wrap gap-3 mt-1">

                                                @if($rundown->speaker && $rundown->speaker !== '-')
                                                    <div class="text-secondary small">
                                                        <i class="ti ti-microphone-2 me-1"></i>
                                                        {{ $rundown->speaker }}
                                                    </div>
                                                @endif

                                                @if($rundown->location)
                                                    <div class="text-secondary small">
                                                        <i class="ti ti-map-pin me-1"></i>
                                                        {{ $rundown->location }}
                                                    </div>
                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @endforeach

                    @else

                        <div class="event-gallery-empty">

                            <i class="ti ti-list-details"></i>

                            <div class="fw-semibold mt-2">
                                Belum ada rundown
                            </div>

                            <div class="text-secondary small">
                                Rundown acara belum ditambahkan.
                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>
        <div class="tab-pane fade"
            id="sponsorship-pane"
            role="tabpanel"
            aria-labelledby="sponsorship-tab"
            tabindex="0">

            <div class="card">

                <div class="card-header">

                    <div>
                        <h3 class="card-title mb-1">
                            <i class="ti ti-heart-handshake me-2"></i>
                            Peluang Amal Shalih
                        </h3>

                        <div class="text-secondary small">
                            Sponsorship / Dukungan Acara
                        </div>
                    </div>

                </div>


                <div class="card-body">

                    <div class="row g-4">

                        {{-- WhatsApp Admin --}}
                        <div class="col-lg-6">

                            <div class="card card-sm border h-100">

                                <div class="card-body">

                                    <div class="d-flex align-items-center gap-3 mb-4">

                                        <span class="avatar avatar-lg bg-success-lt">
                                            <i class="ti ti-brand-whatsapp fs-2"></i>
                                        </span>

                                        <div>
                                            <h3 class="mb-1">
                                                Hubungi WA Admin
                                            </h3>

                                            <div class="text-secondary">
                                                Hubungi admin untuk informasi
                                                sponsorship atau dukungan acara.
                                            </div>
                                        </div>

                                    </div>


                                    @if($event->sponsorship_whatsapp)

                                        @php
                                            $whatsappNumber = preg_replace(
                                                '/[^0-9]/',
                                                '',
                                                $event->sponsorship_whatsapp
                                            );

                                            if (str_starts_with($whatsappNumber, '0')) {
                                                $whatsappNumber = '62' . substr($whatsappNumber, 1);
                                            }
                                        @endphp


                                        <div class="text-secondary small mb-1">
                                            Nomor WhatsApp Admin
                                        </div>

                                        <div class="fw-semibold mb-3">
                                            {{ $event->sponsorship_whatsapp }}
                                        </div>


                                        <a href="https://wa.me/{{ $whatsappNumber }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-success">

                                            <i class="ti ti-brand-whatsapp me-1"></i>
                                            Hubungi Admin

                                        </a>

                                    @else

                                        <div class="event-gallery-empty">

                                            <i class="ti ti-brand-whatsapp"></i>

                                            <div class="fw-semibold mt-2">
                                                WhatsApp Admin Belum Tersedia
                                            </div>

                                            <div class="text-secondary small">
                                                Informasi kontak sponsorship belum
                                                ditambahkan.
                                            </div>

                                        </div>

                                    @endif

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="card card-sm border h-100">

                                <div class="card-body">

                                    <div class="d-flex align-items-center gap-3 mb-4">

                                        <span class="avatar avatar-lg bg-primary-lt">
                                            <i class="ti ti-qrcode fs-2"></i>
                                        </span>

                                        <div>
                                            <h3 class="mb-1">
                                                QRIS
                                            </h3>

                                            <div class="text-secondary">
                                                Dukungan acara melalui QRIS.
                                            </div>
                                        </div>

                                    </div>

                                    @if($event->sponsorship_qris)

                                        <div class="text-center">

                                            <div class="border rounded p-3 d-inline-block bg-white">

                                                <img src="{{ Storage::url($event->sponsorship_qris) }}"
                                                    alt="QRIS {{ $event->name }}"
                                                    class="img-fluid"
                                                    style="
                                                        max-width: 320px;
                                                        max-height: 400px;
                                                        object-fit: contain;
                                                    ">

                                            </div>

                                            <div class="text-secondary small mt-3">
                                                Scan QRIS untuk memberikan dukungan
                                                terhadap acara ini.
                                            </div>

                                        </div>

                                    @else

                                        <div class="event-gallery-empty">

                                            <i class="ti ti-qrcode-off"></i>

                                            <div class="fw-semibold mt-2">
                                                QRIS Belum Tersedia
                                            </div>

                                            <div class="text-secondary small">
                                                QRIS untuk dukungan acara belum
                                                ditambahkan.
                                            </div>

                                        </div>

                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
        </div>
        <div class="tab-pane fade"
            id="participants-pane"
            role="tabpanel"
            aria-labelledby="participants-tab"
            tabindex="0">

            <div class="card">
                <div class="card-header event-participants-header d-block">

                    <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-start gap-2">

                        <div>
                            <h3 class="card-title mb-1">
                                <i class="ti ti-users me-2"></i>
                                Daftar Peserta Event {{ $event->name }}
                            </h3>

                            <div class="text-secondary small">
                                Peserta yang telah melakukan pendaftaran pada event ini.
                            </div>
                        </div>

                        <div class="header-actions d-flex flex-column flex-md-row gap-2">
                            @if($canViewAll)
                                <a href="{{ route('events.participants.exportPdf', $event->id) }}"
                                id="exportParticipantsPdf"
                                class="btn btn-outline-danger btn-sm w-100 w-md-auto">
                                    <i class="ti ti-file-type-pdf me-1"></i>
                                    Ekspor PDF
                                </a>
                            @endif

                            @if($canCheckIn && ! $event->isCheckinFinished())
                                <button type="button"
                                        class="btn btn-success btn-sm w-100 w-md-auto"
                                        data-bs-toggle="modal"
                                        data-bs-target="#checkinModal">
                                    <i class="ti ti-scan me-1"></i>
                                    Check-in Peserta
                                </button>
                            @endif
                        </div>

                    </div>

                </div>

                <div class="card-body">
                    <style>
                        .part-stat {
                            height: 100%;
                            padding: .875rem 1rem;
                            border: 1px solid var(--tblr-border-color);
                            border-radius: .75rem;
                            background: var(--tblr-bg-surface);
                        }
                        .part-stat-label { font-size: .8125rem; color: var(--tblr-secondary); }
                        .part-stat-value { margin-top: .125rem; font-size: 1.5rem; font-weight: 700; line-height: 1.2; }

                        .participants-table th,
                        .participants-table td { white-space: nowrap; }
                        .part-stat-filter { cursor: pointer; transition: border-color .15s, box-shadow .15s; }
                        .part-stat-filter:hover { border-color: var(--tblr-primary); }
                        .part-stat-filter.active {
                            border-color: var(--tblr-primary);
                            box-shadow: 0 0 0 .15rem rgba(var(--tblr-primary-rgb), .25);
                        }
                        .part-stat-filter,
                        .part-stat-filter-gender { cursor: pointer; transition: border-color .15s, box-shadow .15s; }
                        .part-stat-filter:hover,
                        .part-stat-filter-gender:hover { border-color: var(--tblr-primary); }
                        .part-stat-filter.active,
                        .part-stat-filter-gender.active {
                            border-color: var(--tblr-primary);
                            box-shadow: 0 0 0 .15rem rgba(var(--tblr-primary-rgb), .25);
                        }
                        .voucher-filter { cursor: pointer; transition: box-shadow .15s; }
                        .voucher-filter:hover { box-shadow: 0 0 0 .15rem rgba(var(--tblr-green-rgb), .25); }
                        .voucher-filter.active { background: var(--tblr-green) !important; color: #fff !important; }
                        @media (min-width: 768px) {
                            .w-md-auto { width: auto !important; }
                        }
                    </style>

                    @if($canViewAll)
                        @php
                            $ci = fn (string $key) => $checkinSummary[$key]['in'] . ' sudah check-in · ' . $checkinSummary[$key]['out'] . ' belum';
                        @endphp
                        <div class="row g-3 mb-3">
                            <div class="col-6 col-lg-3">
                                <div class="part-stat">
                                    <div class="part-stat-label"><i class="ti ti-users me-1"></i>Total Peserta</div>
                                    <div class="part-stat-value">{{ $genderSummary['total'] }}</div>
                                    <div class="small text-secondary mt-1">{{ $ci('total') }}</div>
                                    @if($genderSummary['cancelled'] > 0)
                                        <div class="small text-secondary mt-1">{{ $genderSummary['cancelled'] }} dibatalkan tidak dihitung</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-6 col-lg-3">
                                <div class="part-stat">
                                    <div class="part-stat-label"><i class="ti ti-clock me-1"></i>Belum Lunas</div>
                                    <div class="part-stat-value text-warning">{{ $genderSummary['pending'] }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3">
                                <div class="part-stat part-stat-filter-gender" data-gender="1" role="button" tabindex="0">
                                    <div class="part-stat-label"><i class="ti ti-gender-male me-1"></i>Laki-laki</div>
                                    <div class="part-stat-value text-blue">{{ $genderSummary['male'] }}</div>
                                    <div class="small text-secondary mt-1">{{ $ci('male') }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3">
                                <div class="part-stat part-stat-filter-gender" data-gender="2" role="button" tabindex="0">
                                    <div class="part-stat-label"><i class="ti ti-gender-female me-1"></i>Perempuan</div>
                                    <div class="part-stat-value text-pink">{{ $genderSummary['female'] }}</div>
                                    <div class="small text-secondary mt-1">{{ $ci('female') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-4">
                                <div class="part-stat part-stat-filter" data-type="regular" role="button" tabindex="0">
                                    <div class="part-stat-label"><i class="ti ti-ticket me-1"></i>Peserta Reguler</div>
                                    <div class="part-stat-value">{{ $typeSummary['regular'] }}</div>
                                    <div class="small text-secondary mt-1">{{ $ci('regular') }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="part-stat part-stat-filter" data-type="sponsor" role="button" tabindex="0">
                                    <div class="part-stat-label"><i class="ti ti-heart-handshake me-1"></i>Peserta Sponsor</div>
                                    <div class="part-stat-value text-purple">{{ $typeSummary['sponsor'] }}</div>
                                    {{-- <div class="part-stat-value">{{ $typeSummary['sponsor'] }}</div> --}}
                                    <div class="small text-secondary mt-1">{{ $ci('sponsor') }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="part-stat part-stat-filter" data-type="invitation" role="button" tabindex="0">
                                    <div class="part-stat-label"><i class="ti ti-mail-opened me-1"></i>Peserta Undangan</div>
                                    <div class="part-stat-value text-cyan">{{ $typeSummary['invitation'] }}</div>
                                    {{-- <div class="part-stat-value">{{ $typeSummary['invitation'] }}</div> --}}
                                    <div class="small text-secondary mt-1">{{ $ci('invitation') }}</div>
                                </div>
                            </div>
                        </div>
                        @if($canManage && $voucherSummary['participants'] > 0)
                            <div class="part-stat mb-3">
                                <div class="part-stat-label"><i class="ti ti-discount-2 me-1"></i>Penggunaan Voucher</div>

                                <div class="d-flex flex-wrap align-items-baseline gap-2">
                                    <div class="part-stat-value text-green">{{ $voucherSummary['participants'] }} peserta</div>
                                    <div class="text-secondary small">
                                        dari {{ $voucherSummary['transactions'] }} transaksi ·
                                        total potongan Rp {{ number_format($voucherSummary['discount'], 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="table-responsive mt-2">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Kode Voucher</th>
                                                <th class="text-end">Transaksi</th>
                                                <th class="text-end">Peserta</th>
                                                <th class="text-end">Total Potongan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($voucherSummary['breakdown'] as $row)
                                                <tr>
                                                    <td>
                                                        <button type="button"
                                                                class="badge bg-green-lt border-0 voucher-filter"
                                                                data-voucher="{{ $row['code'] }}"
                                                                title="Klik untuk memfilter peserta">
                                                            {{ $row['code'] }}
                                                        </button>
                                                    </td>
                                                    <td class="text-end">{{ $row['transactions'] }}</td>
                                                    <td class="text-end">{{ $row['participants'] }}</td>
                                                    <td class="text-end">Rp {{ number_format($row['discount'], 0, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                        @if($canManage && $financeSummary)
                            @php $fmt = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

                            <div class="part-stat mb-3">
                                <div class="part-stat-label"><i class="ti ti-report-money me-1"></i>Data Finance Event</div>

                                <div class="row g-3 mt-1">
                                    <div class="col-6 col-lg-3">
                                        <div class="text-secondary small">Ticketing (kotor)</div>
                                        <div class="fw-bold fs-3">{{ $fmt($financeSummary['gross']) }}</div>
                                        <div class="text-secondary small">{{ $financeSummary['transactions'] }} transaksi lunas</div>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <div class="text-secondary small">Potongan Voucher</div>
                                        <div class="fw-bold fs-3 text-orange">− {{ $fmt($financeSummary['discount']) }}</div>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <div class="text-secondary small">Pemasukan Bersih</div>
                                        <div class="fw-bold fs-3 text-green">{{ $fmt($financeSummary['income']) }}</div>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <div class="text-secondary small">Belum Masuk</div>
                                        <div class="fw-bold fs-3 text-azure">{{ $fmt($financeSummary['pending']) }}</div>
                                        <div class="text-secondary small">menunggu bayar/konfirmasi</div>
                                    </div>
                                </div>
                                <hr class="my-3">
                                @php
                                    $accountGroups = [
                                        [
                                            'title' => 'Pendapatan Event',
                                            'icon'  => 'ti-trending-up',
                                            'color' => 'green',
                                            'rows'  => collect($financeSummary['revenue_accounts'] ?? []),
                                        ],
                                        [
                                            'title' => 'Biaya Event',
                                            'icon'  => 'ti-trending-down',
                                            'color' => 'red',
                                            'rows'  => collect($financeSummary['expense_accounts'] ?? []),
                                        ],
                                    ];

                                    $totalPendapatan = $accountGroups[0]['rows']->sum('amount');
                                    $totalBiaya      = $accountGroups[1]['rows']->sum('amount');
                                    $saldoEvent      = $totalPendapatan - $totalBiaya;
                                @endphp

                                <div class="row g-3 mt-1">
                                    @foreach($accountGroups as $grp)
                                        <div class="col-12 col-lg-4">
                                            <div class="border rounded p-3 h-100">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <div class="text-secondary small">
                                                        <i class="ti {{ $grp['icon'] }} me-1"></i>{{ $grp['title'] }}
                                                    </div>
                                                    <div class="fw-bold text-{{ $grp['color'] }}">
                                                        {{ $fmt($grp['rows']->sum('amount')) }}
                                                    </div>
                                                </div>

                                                <div style="max-height: 320px; overflow-y: auto;">
                                                    @forelse($grp['rows'] as $row)
                                                        <div class="d-flex justify-content-between py-1 border-top small {{ (float) $row['amount'] == 0 ? 'text-secondary' : '' }}">
                                                            <span>
                                                                @if(!empty($row['code']))
                                                                    <span class="text-secondary me-1">{{ $row['code'] }}</span>
                                                                @endif
                                                                {{ $row['name'] }}
                                                            </span>
                                                            <span class="{{ (float) $row['amount'] == 0 ? '' : 'fw-semibold' }}">{{ $fmt($row['amount']) }}</span>
                                                        </div>
                                                    @empty
                                                        <div class="text-secondary small fst-italic border-top pt-2">
                                                            Belum ada akun yang terpakai di event ini.
                                                        </div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Saldo Event = Akun Pendapatan − Akun Biaya --}}
                                    <div class="col-12 col-lg-4">
                                        <div class="border rounded p-3 h-100">
                                            <div class="text-secondary small mb-2">
                                                <i class="ti ti-scale me-1"></i>Saldo Event
                                            </div>

                                            <div class="fw-bold fs-1 {{ $saldoEvent >= 0 ? 'text-green' : 'text-red' }}">
                                                {{ $saldoEvent < 0 ? '− ' : '' }}{{ $fmt(abs($saldoEvent)) }}
                                            </div>

                                            <div class="text-secondary small mb-3">
                                                {{ $saldoEvent >= 0 ? 'Surplus' : 'Defisit' }}
                                            </div>

                                            {{-- <div class="d-flex justify-content-between py-1 border-top small">
                                                <span class="text-secondary">Akun Pendapatan</span>
                                                <span class="fw-semibold text-green">{{ $fmt($totalPendapatan) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-1 border-top small">
                                                <span class="text-secondary">Akun Biaya</span>
                                                <span class="fw-semibold text-red">− {{ $fmt($totalBiaya) }}</span>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($genderSummary['unknown'] > 0)
                            <div class="alert alert-warning mb-3">
                                <div class="d-flex">
                                    <i class="ti ti-alert-triangle fs-2 me-3"></i>
                                    <div class="flex-fill">
                                        <h4 class="alert-title">
                                            {{ $genderSummary['unknown'] }} peserta belum memiliki data gender
                                        </h4>
                                        <div class="text-secondary">
                                            Jumlah laki-laki dan perempuan di atas belum lengkap, sehingga pembagian kursi belum akurat.
                                            Minta peserta berikut melengkapi data diri di profilnya.
                                        </div>

                                        <a class="btn btn-sm btn-warning mt-2" data-bs-toggle="collapse" href="#unknownGenderList">
                                            Lihat daftar peserta
                                        </a>

                                        <div class="collapse mt-3" id="unknownGenderList">
                                            @foreach($unknownGender as $reg)
                                                @php
                                                    $phone = preg_replace('/\D/', '', $reg->user?->phone ?? '');
                                                    if ($phone !== '' && str_starts_with($phone, '0')) {
                                                        $phone = '62' . substr($phone, 1);
                                                    }
                                                    $waText = "Halo {$reg->participant_name}, mohon lengkapi data diri "
                                                        . "(jenis kelamin, tanggal lahir, dan alamat) di profil Ruang Kembali "
                                                        . "untuk pembagian kursi event {$event->name}. Terima kasih.";
                                                @endphp

                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 border-top">
                                                    <span class="fw-semibold">{{ $reg->participant_name }}</span>

                                                    @if($canManage)
                                                        @if($phone !== '')
                                                            <a href="https://wa.me/{{ $phone }}?text={{ rawurlencode($waText) }}"
                                                            target="_blank" rel="noopener" class="btn btn-sm btn-outline-success">
                                                                <i class="ti ti-brand-whatsapp me-1"></i> Ingatkan
                                                            </a>
                                                        @elseif(!$reg->user_id)
                                                            @include('events.partials.guest-gender-form', ['registration' => $reg])
                                                        @else
                                                            <span class="text-secondary small">Nomor HP belum diisi</span>
                                                        @endif
                                                    @else
                                                        <span class="text-secondary small">
                                                            {{ $reg->user_id ? 'Belum melengkapi profil' : 'Peserta tamu' }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    @endif
                    <div id="typeFilterInfo" class="alert alert-info py-2 d-none align-items-center justify-content-between">
                        <span>Menampilkan peserta <strong id="typeFilterLabel"></strong></span>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="typeFilterClear">Tampilkan semua</button>
                    </div>
                    <div class="table-responsive">
                        <table id="participantsTable" class="table table-vcenter participants-table w-100">
                            <thead>
                                <tr>
                                    <th width="60">No</th>
                                    <th>Peserta</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Pembayaran</th>
                                    <th>Kode Tiket</th>
                                    <th>Waktu terdaftar</th>
                                    <th>Status Check-in</th>
                                    @if($event->certificate)
                                        <th>E-Certificate</th>
                                    @endif
                                    @if($canRowCheckIn)
                                        <th></th>
                                    @endif
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <div class="event-sticky-cta d-md-none">
        @unless($event->end_at->isPast())
            @include('events.partials.register_button', ['class' => 'btn-daftar-event'])
        @endunless
    </div>
    <form id="delete-form"
        action="{{ route('events.destroy', $event->id) }}"
        method="POST"
        class="d-none">

        @csrf
        @method('DELETE')

    </form>
    <div class="modal modal-blur fade" id="ticketQrModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ti ti-qrcode me-2"></i>
                        QR Code Tiket
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="fw-semibold" id="ticketQrName">-</div>
                    <div class="text-secondary small mb-3" id="ticketQrCode">-</div>

                    <div class="d-inline-block border rounded p-3 bg-white">
                        <div id="ticketQrBox"></div>
                    </div>

                    <div class="text-secondary small mt-3">
                        Tunjukkan QR ini ke panitia saat check-in.
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($canCheckIn && ! $event->isCheckinFinished())

        <div class="modal modal-blur fade" id="checkinModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="ti ti-scan me-2"></i>
                            Check-in Peserta
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        @unless($event->isCheckinOpen())
                            <div class="alert alert-warning">
                                <div class="d-flex">
                                    <i class="ti ti-clock-pause fs-2 me-3"></i>
                                    <div>
                                        Check-in belum dibuka. Check-in hanya bisa dilakukan pada hari acara,
                                        <strong>{{ $event->start_at->translatedFormat('d F Y') }}</strong>.
                                    </div>
                                </div>
                            </div>
                        @endunless
                        <div class="mb-3">
                            <label class="form-label">Kode Tiket</label>
                            <div class="input-group">
                                <input type="text"
                                       class="form-control"
                                       id="checkinTicketInput"
                                       placeholder="Contoh: TKT-9F3K2A"
                                       autocomplete="off"
                                       autofocus>
                                <button type="button" class="btn btn-outline-secondary" id="checkinSearchBtn">
                                    <i class="ti ti-search me-1"></i>
                                    Cari
                                </button>
                            </div>
                            <div class="form-text">
                                Masukkan atau scan kode tiket, lalu tekan Enter atau klik Cari untuk menampilkan data peserta.
                            </div>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="checkinAutoSwitch" checked>
                            <label class="form-check-label" for="checkinAutoSwitch">Check-in otomatis setelah scan</label>
                        </div>
                        <button type="button" class="btn btn-outline-primary w-100 mt-2" id="startScanBtn">
                            <i class="ti ti-camera me-1"></i> Scan dengan Kamera
                        </button>
                        <div id="qr-reader" class="mt-3 d-none"></div>
                        {{-- Kartu preview peserta hasil pencarian --}}
                        <div id="checkinParticipantCard" class="card card-sm border d-none">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <span class="avatar me-3">
                                        <i class="ti ti-user"></i>
                                    </span>
                                    <div>
                                        <div class="fw-semibold" id="checkinParticipantName">-</div>
                                        <div class="text-secondary small" id="checkinParticipantEmail">-</div>
                                    </div>
                                    <div class="ms-auto">
                                        <span class="badge" id="checkinParticipantStatusBadge">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="checkinResultBox" class="d-none mt-3">

                            <div class="alert" id="checkinResultAlert" role="alert">
                                <div class="d-flex">
                                    <i class="ti me-2" id="checkinResultIcon"></i>
                                    <div>
                                        <div class="fw-semibold" id="checkinResultTitle"></div>
                                        <div class="text-secondary small" id="checkinResultMessage"></div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                            Tutup
                        </button>
                        <button type="button" class="btn btn-success" id="checkinSubmitBtn" disabled>
                            <i class="ti ti-check me-1"></i>
                            Check-in
                        </button>
                    </div>

                </div>
            </div>
        </div>

        @push('js')
        <script src="https://unpkg.com/html5-qrcode"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const modalEl = document.getElementById('checkinModal');
                const ticketInput = document.getElementById('checkinTicketInput');
                const searchBtn = document.getElementById('checkinSearchBtn');
                const submitBtn = document.getElementById('checkinSubmitBtn');

                const participantCard = document.getElementById('checkinParticipantCard');
                const participantName = document.getElementById('checkinParticipantName');
                const participantEmail = document.getElementById('checkinParticipantEmail');
                const participantStatusBadge = document.getElementById('checkinParticipantStatusBadge');

                const resultBox = document.getElementById('checkinResultBox');
                const resultAlert = document.getElementById('checkinResultAlert');
                const resultIcon = document.getElementById('checkinResultIcon');
                const resultTitle = document.getElementById('checkinResultTitle');
                const resultMessage = document.getElementById('checkinResultMessage');

                let foundTicketCode = null;
                let foundEligible = false;
                let scanner = null;
                let scanBusy = false;
                let lastCode = null;
                let lastAt = 0;

                const readerEl   = document.getElementById('qr-reader');
                const autoSwitch = document.getElementById('checkinAutoSwitch');
                const startBtn   = document.getElementById('startScanBtn');

                function normalizeScan(text) {
                    let v = (text || '').trim();

                    // Kalau isi QR berupa tautan, ambil parameter kodenya bila ada
                    if (/^https?:\/\//i.test(v)) {
                        try {
                            const u = new URL(v);
                            v = u.searchParams.get('ticket_code') || u.searchParams.get('code') || v;
                        } catch (e) { /* biarkan apa adanya */ }
                    }

                    return v.toUpperCase();
                }

                function beep(ok) {
                    try {
                        const ctx  = new (window.AudioContext || window.webkitAudioContext)();
                        const osc  = ctx.createOscillator();
                        const gain = ctx.createGain();

                        osc.frequency.value = ok ? 880 : 220;
                        gain.gain.value = 0.08;
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start();
                        osc.stop(ctx.currentTime + (ok ? 0.12 : 0.3));
                        osc.onended = () => ctx.close();
                    } catch (e) { /* tanpa suara pun tidak apa-apa */ }

                    if (navigator.vibrate) navigator.vibrate(ok ? 120 : [120, 80, 120]);
                }

                async function onScan(decodedText) {
                    const code = normalizeScan(decodedText);
                    const now  = Date.now();

                    // Abaikan pindaian ganda: sedang diproses, atau kode yang sama dalam 4 detik
                    if (scanBusy || (code === lastCode && now - lastAt < 4000)) return;

                    scanBusy = true;
                    lastCode = code;
                    lastAt   = now;

                    ticketInput.value = code;

                    await searchTicket();

                    if (autoSwitch.checked && foundEligible) {
                        await submitCheckin();
                    }

                    const ok = autoSwitch.checked
                        ? (!resultBox.classList.contains('d-none') && resultAlert.classList.contains('alert-success'))
                        : foundEligible;

                    beep(ok);

                    // Jeda singkat supaya hasilnya terbaca, lalu siap untuk tiket berikutnya
                    setTimeout(() => { scanBusy = false; }, 1800);
                }

                async function startScanner() {
                    if (scanner) return;   // cegah dua pemindai berjalan bersamaan

                    if (!window.isSecureContext) {
                        showResult(false, 'Kamera tidak tersedia', 'Pemindai kamera hanya berfungsi lewat HTTPS. Gunakan kolom kode tiket.');
                        ticketInput.focus();
                        return;
                    }

                    readerEl.classList.remove('d-none');
                    scanner = new Html5Qrcode('qr-reader');

                    try {
                        await scanner.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 240, height: 240 } },
                            onScan,
                            () => {}           // abaikan galat "belum ada QR di layar"
                        );
                        startBtn.classList.add('d-none');
                    } catch (err) {
                        scanner = null;
                        readerEl.classList.add('d-none');
                        startBtn.classList.remove('d-none');

                        const denied = err && /permission|denied|notallowed/i.test(String(err));

                        showResult(
                            false,
                            'Kamera tidak bisa dibuka',
                            denied
                                ? 'Izin kamera ditolak. Izinkan kamera di pengaturan browser, lalu tekan "Aktifkan kamera".'
                                : 'Kamera tidak ditemukan atau sedang dipakai aplikasi lain. Gunakan kolom kode tiket.'
                        );
                        ticketInput.focus();
                    }
                }

                async function stopScanner() {
                    if (scanner) {
                        try { await scanner.stop(); scanner.clear(); } catch (e) { /* sudah berhenti */ }
                        scanner = null;
                    }
                    readerEl.classList.add('d-none');
                    startBtn.classList.remove('d-none');
                    scanBusy = false;
                }

                startBtn.addEventListener('click', startScanner);

                // matikan kamera saat modal ditutup
                modalEl.addEventListener('hidden.bs.modal', stopScanner);
                function resetModalState() {
                    ticketInput.value = '';
                    participantCard.classList.add('d-none');
                    resultBox.classList.add('d-none');
                    submitBtn.disabled = true;
                    foundTicketCode = null;
                    foundEligible = false;
                }

                function hideResult() {
                    resultBox.classList.add('d-none');
                }

                function showResult(success, title, message) {
                    resultBox.classList.remove('d-none');
                    resultAlert.className = 'alert ' + (success ? 'alert-success' : 'alert-danger');
                    resultIcon.className = 'ti me-2 ' + (success ? 'ti-circle-check' : 'ti-alert-circle');
                    resultTitle.textContent = title;
                    resultMessage.textContent = message;
                }

                function showParticipantCard(participant) {
                    participantCard.classList.remove('d-none');
                    participantName.textContent = participant.name ?? '-';
                    participantEmail.textContent = participant.email ?? '';

                    const statusMap = {
                        attended:  { label: 'Sudah Check-in',       class: 'bg-success-lt' },
                        paid:      { label: 'Lunas',                class: 'bg-primary-lt' },
                        confirmed: { label: 'Terkonfirmasi',        class: 'bg-primary-lt' },
                        pending:   { label: 'Menunggu Pembayaran',  class: 'bg-warning-lt' },
                        cancelled: { label: 'Dibatalkan',           class: 'bg-danger-lt' },
                    };
                    const info = statusMap[participant.status] ?? { label: participant.status ?? '-', class: 'bg-secondary-lt' };

                    participantStatusBadge.textContent = info.label;
                    participantStatusBadge.className = 'badge ' + info.class;
                }

                function updateRowStatus(ticketCode) {
                    const row = document.querySelector('tr[data-ticket-code="' + CSS.escape(ticketCode) + '"]');
                    if (!row) return;

                    const cell = row.querySelector('.checkin-status-cell');
                    if (!cell) return;

                    cell.innerHTML = '<span class="badge bg-success-lt"><i class="ti ti-shield-check me-1"></i> Sudah Check-in</span>';
                }

                async function searchTicket() {
                    const ticketCode = ticketInput.value.trim().toUpperCase();

                    hideResult();
                    participantCard.classList.add('d-none');
                    submitBtn.disabled = true;
                    foundTicketCode = null;
                    foundEligible = false;

                    if (!ticketCode) {
                        showResult(false, 'Kode tiket kosong', 'Masukkan kode tiket terlebih dahulu.');
                        return;
                    }

                    searchBtn.disabled = true;

                    try {
                        const response = await fetch('{{ route("events.participants.lookup", $event->id) }}?ticket_code=' + encodeURIComponent(ticketCode), {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                            },
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            showParticipantCard(data.participant);
                            foundTicketCode = ticketCode;

                            if (data.checkin_open === false) {
                                showResult(false, 'Check-in Belum Dibuka', 'Check-in hanya bisa dilakukan pada hari acara.');
                                foundEligible = false;
                            } else if (data.participant.status === 'attended') {
                                showResult(false, 'Sudah Check-in', 'Peserta ini sudah check-in sebelumnya.');
                                foundEligible = false;
                            } else if (['paid', 'confirmed'].includes(data.participant.status)) {
                                foundEligible = true;
                            } else {
                                showResult(false, 'Belum Bisa Check-in', 'Peserta belum menyelesaikan pembayaran/konfirmasi.');
                                foundEligible = false;
                            }
                        } else {
                            showResult(false, 'Tidak Ditemukan', data.message ?? 'Kode tiket tidak ditemukan untuk event ini.');
                        }

                    } catch (error) {
                        showResult(false, 'Terjadi Kesalahan', 'Gagal menghubungi server. Coba lagi.');
                    } finally {
                        searchBtn.disabled = false;
                        submitBtn.disabled = !foundEligible;
                    }
                }

                async function submitCheckin() {
                    if (!foundTicketCode || !foundEligible) return;

                    submitBtn.disabled = true;

                    try {
                        const response = await fetch('{{ route("events.participants.checkinScan", $event->id) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({ ticket_code: foundTicketCode }),
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            showResult(true, 'Check-in Berhasil', data.message ?? (data.participant?.name ?? 'Peserta') + ' berhasil di-check-in.');
                            participantsTable?.ajax.reload(null, false);

                            if (data.participant) {
                                showParticipantCard(data.participant);
                            }

                            foundEligible = false;
                        } else {
                            showResult(false, 'Check-in Gagal', data.message ?? 'Kode tiket tidak valid atau sudah check-in.');
                        }

                    } catch (error) {
                        showResult(false, 'Terjadi Kesalahan', 'Gagal menghubungi server. Coba lagi.');
                    } finally {
                        submitBtn.disabled = true;
                    }
                }

                searchBtn.addEventListener('click', searchTicket);
                submitBtn.addEventListener('click', submitCheckin);

                ticketInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        searchTicket();
                    }
                });

                if (modalEl) {
                    modalEl.addEventListener('shown.bs.modal', function () {
                        resetModalState();
                        startScanner();     // kamera lebih dulu; kolom kode tetap bisa dipakai kapan saja
                    });
                }
            });
        </script>
        @if(session('open_tab') === 'participants')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const tab = document.getElementById('participants-tab');
                    if (tab) bootstrap.Tab.getOrCreateInstance(tab).show();
                });
            </script>
        @endif
        @endpush

    @endif  

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.addEventListener('click', function (e) {
                const copyBtn = e.target.closest('.btn-copy-ticket');
                if (copyBtn) {
                    navigator.clipboard.writeText(copyBtn.dataset.url).then(() => {
                        const icon = copyBtn.querySelector('i');
                        icon.className = 'ti ti-check';
                        setTimeout(() => icon.className = 'ti ti-link', 1500);
                    });
                    return;
                }

                const waBtn = e.target.closest('.btn-wa-ticket');
                if (waBtn) {
                    const text = `Assalamualaikum ${waBtn.dataset.name},\n\n`
                        + `Berikut tiket Anda untuk acara "${waBtn.dataset.event}". `
                        + `Tunjukkan QR pada halaman ini ke panitia saat check-in:\n${waBtn.dataset.url}`;
                    window.open('https://wa.me/?text=' + encodeURIComponent(text), '_blank', 'noopener');
                }
            });
            const modalEl = document.getElementById('ticketQrModal');
            if (!modalEl) return;

            const box = document.getElementById('ticketQrBox');

            modalEl.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                if (!btn) return;

                const code = btn.dataset.ticketCode;

                document.getElementById('ticketQrName').textContent = btn.dataset.name;
                document.getElementById('ticketQrCode').textContent = code;

                box.innerHTML = '';
                new QRCode(box, {
                    text: code,
                    width: 220,
                    height: 220,
                    correctLevel: QRCode.CorrectLevel.M,
                });
            });
        });
    </script>

    <script>
        let participantsTable = null;
        let activeType = null;
        const typeLabels = { regular: 'reguler', sponsor: 'sponsor', invitation: 'undangan' };

        document.getElementById('participants-tab').addEventListener('shown.bs.tab', function () {
            if (participantsTable) {
                participantsTable.columns.adjust();
                return;
            }

            participantsTable = new DataTable('#participantsTable', {
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: {
                    url: '{{ route("events.participants.data", $event->id) }}',
                    data: function (d) {
                        if (activeType)    d.registration_type = activeType;
                        if (activeVoucher) d.voucher_code = activeVoucher;
                        if (activeGender)  d.gender = activeGender;
                    },
                },
                order: [[5, 'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'participant', name: 'participant' },
                    { data: 'gender', name: 'gender', searchable: false },
                    { data: 'payment', name: 'status', searchable: false },
                    { data: 'ticket_code', name: 'ticket_code' },
                    { data: 'registered', name: 'registered', searchable: false },
                    { data: 'checkin', name: 'checkin', searchable: false, orderSequence: ['desc', 'asc'] },
                    @if($event->certificate)
                    { data: 'certificate', name: 'certificate', orderable: false, searchable: false },
                    @endif
                    @if($canRowCheckIn)
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                    @endif
                ],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ peserta',
                    infoEmpty: 'Belum ada peserta',
                    emptyTable: 'Belum ada pendaftaran peserta untuk event ini.',
                    zeroRecords: 'Peserta tidak ditemukan',
                    processing: 'Memuat...',
                    paginate: { previous: '‹', next: '›' },
                },
            });
            $(document).on('click', '.btn-row-checkin', async function () {
            const btn  = this;
            const code = btn.dataset.code;
            const name = btn.dataset.name;

            const confirmed = await Swal.fire({
                title: 'Check-in peserta?',
                text: name,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, check-in',
                cancelButtonText: 'Batal',
            });

            if (!confirmed.isConfirmed) return;

            btn.disabled = true;

            try {
                const response = await fetch('{{ route("events.participants.checkinScan", $event->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ ticket_code: code }),
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    Swal.fire({ icon: 'success', title: 'Check-in berhasil', text: name, timer: 1500, showConfirmButton: false });
                    participantsTable.ajax.reload(null, false);
                } else {
                    btn.disabled = false;
                    Swal.fire('Check-in gagal', data.message ?? 'Tidak bisa melakukan check-in.', 'error');
                }
            } catch (e) {
                btn.disabled = false;
                Swal.fire('Terjadi kesalahan', 'Gagal menghubungi server. Coba lagi.', 'error');
            }
        });
        });
        let activeVoucher = null;
        let activeGender = null;
        const genderLabels = { '1': 'laki-laki', '2': 'perempuan' };
        function applyFilters() {
            document.querySelectorAll('.part-stat-filter').forEach(el =>
                el.classList.toggle('active', el.dataset.type === activeType));
            document.querySelectorAll('.part-stat-filter-gender').forEach(el =>
                el.classList.toggle('active', el.dataset.gender === activeGender));
            document.querySelectorAll('.voucher-filter').forEach(el =>
                el.classList.toggle('active', el.dataset.voucher === activeVoucher));

            const labels = [];
            if (activeType)    labels.push(typeLabels[activeType]);
            if (activeGender)  labels.push(genderLabels[activeGender]);
            if (activeVoucher) labels.push('voucher ' + activeVoucher);

            const info = document.getElementById('typeFilterInfo');
            const show = labels.length > 0;
            info.classList.toggle('d-none', !show);
            info.classList.toggle('d-flex', show);
            document.getElementById('typeFilterLabel').textContent = labels.join(' · ');

            participantsTable?.ajax.reload();

            document.getElementById('participantsTable')
                .scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function setTypeFilter(type) {
            activeType = (activeType === type) ? null : type;
            applyFilters();
        }

        function setVoucherFilter(code) {
            activeVoucher = (activeVoucher === code) ? null : code;   // klik lagi = matikan
            applyFilters();
        }
        function setGenderFilter(g) {
            activeGender = (activeGender === g) ? null : g;   // klik lagi = matikan
            applyFilters();
        }
        document.querySelectorAll('.part-stat-filter').forEach(el => {
            el.addEventListener('click', () => setTypeFilter(el.dataset.type));
            el.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); setTypeFilter(el.dataset.type); }
            });
        });

        document.querySelectorAll('.voucher-filter').forEach(el =>
            el.addEventListener('click', () => setVoucherFilter(el.dataset.voucher)));
        document.querySelectorAll('.part-stat-filter-gender').forEach(el => {
            el.addEventListener('click', () => setGenderFilter(el.dataset.gender));
            el.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); setGenderFilter(el.dataset.gender); }
            });
        });
        document.getElementById('typeFilterClear').addEventListener('click', () => {
            activeType = null;
            activeVoucher = null;
            activeGender = null;
            applyFilters();
        });
        document.getElementById('exportParticipantsPdf')?.addEventListener('click', function (e) {
            e.preventDefault();

            const params = new URLSearchParams();
            if (activeType)    params.set('registration_type', activeType);
            if (activeVoucher) params.set('voucher_code', activeVoucher);
            if (activeGender)  params.set('gender', activeGender);

            const base = '{{ route("events.participants.exportPdf", $event->id) }}';
            window.open(params.toString() ? base + '?' + params : base, '_blank', 'noopener');
        });
    </script>
@endpush
</div>

@endsection