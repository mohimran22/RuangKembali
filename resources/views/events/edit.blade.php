@extends('tablar::page')

@section('content')
<div class="page-header d-print-none mb-4">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col d-flex align-items-center">
                <a href="{{ route('events.index') }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-arrow-left"></i>
                </a>
                
                    <h2 class="page-title mb-0">Ubah Data Event</h2>
                
            </div>
        </div>
    </div>
</div>
    <div class="page-body">
        <div class="container-xl">
            <div class="card shadow-sm border-0">
                <div class="card-body px-5 py-4">
                    @if ($errors->any())
                            <div class="alert alert-danger">
                                <div class="fw-bold mb-2">
                                    Terdapat kesalahan:
                                </div>

                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('events.update', $event->id) }}"
                            method="POST"
                            enctype="multipart/form-data"
                            id="eventEditForm">

                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <h4 class="mb-1">Informasi Event</h4>
                                <div class="text-secondary small">
                                    Informasi dasar mengenai event.
                                </div>
                            </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label required">
                                            Nama Event
                                        </label>

                                        <input type="text"
                                            name="name"
                                            class="form-control"
                                            value="{{ old('name', $event->name) }}"
                                            placeholder="Masukkan nama event"
                                            required>
                                    </div>

                                    <div class="col-md-4">

                                        <label class="form-label required">
                                            Kategori
                                        </label>

                                        <select name="event_category_id"
                                                class="form-select select2"
                                                required>

                                            <option value="">
                                                Pilih Kategori
                                            </option>

                                            @foreach($categories as $category)

                                                <option value="{{ $category->id }}"
                                                    {{ old('event_category_id', $event->event_category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </div>
                                    <div class="col-md-4">

                                        <label class="form-label required">
                                            Jenis Event
                                        </label>

                                        <select id="event_type"
                                                name="event_type"
                                                class="form-select select2"
                                                required>

                                            <option value="free"
                                                {{ old('event_type', $event->event_type) === 'free' ? 'selected' : '' }}>
                                                Gratis
                                            </option>

                                            <option value="paid"
                                                {{ old('event_type', $event->event_type) === 'paid' ? 'selected' : '' }}>
                                                Berbayar
                                            </option>

                                        </select>

                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Pembicara
                                        </label>

                                        <select name="speaker_ids[]"
                                                class="form-select select2"
                                                multiple>

                                            @foreach($speakers as $speaker)
                                                <option value="{{ $speaker->id }}"
                                                    {{ in_array($speaker->id, old('speaker_ids', $event->speakers->pluck('id')->toArray())) ? 'selected' : '' }}>
                                                    {{ $speaker->fullname }}
                                                </option>
                                            @endforeach

                                        </select>

                                        <div class="form-hint">
                                            Pilih satu atau lebih pembicara untuk event ini.
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label required">
                                            Deskripsi Event
                                        </label>

                                        <textarea name="description"
                                                rows="7"
                                                class="form-control"
                                                placeholder="Tuliskan deskripsi lengkap mengenai event...">{{ old('description', $event->description) }}</textarea>
                                    </div>
                                </div>
                            <div class="mb-4">

                                <h4 class="mb-1">
                                    Jadwal Event
                                </h4>

                                <div class="text-secondary small">
                                    Atur periode pendaftaran dan waktu pelaksanaan event.
                                </div>

                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Registrasi Dibuka
                                    </label>

                                    <input type="datetime-local"
                                        name="registration_open"
                                        class="form-control"
                                        value="{{ old(
                                            'registration_open',
                                            $event->registration_open?->format('Y-m-d\TH:i')
                                        ) }}">

                                </div>
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Registrasi Ditutup
                                    </label>

                                    <input type="datetime-local"
                                        name="registration_close"
                                        class="form-control"
                                        value="{{ old(
                                            'registration_close',
                                            $event->registration_close?->format('Y-m-d\TH:i')
                                        ) }}">

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label required">
                                        Mulai Event
                                    </label>

                                    <input type="datetime-local"
                                        name="start_at"
                                        class="form-control"
                                        value="{{ old(
                                            'start_at',
                                            $event->start_at?->format('Y-m-d\TH:i')
                                        ) }}"
                                        required>

                                </div>


                                {{-- Selesai Event --}}
                                <div class="col-md-6">

                                    <label class="form-label required">
                                        Selesai Event
                                    </label>

                                    <input type="datetime-local"
                                        name="end_at"
                                        class="form-control"
                                        value="{{ old(
                                            'end_at',
                                            $event->end_at?->format('Y-m-d\TH:i')
                                        ) }}"
                                        required>

                                </div>

                            </div>

                            <div class="mb-4">

                                <h4 class="mb-1">
                                    Lokasi & Tiket
                                </h4>

                                <div class="text-secondary small">
                                    Informasi lokasi, harga tiket, dan kapasitas peserta.
                                </div>

                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-3">

                                    <label class="form-label">
                                        Lokasi
                                    </label>

                                    <input type="text"
                                        name="location"
                                        class="form-control"
                                        value="{{ old('location', $event->location) }}"
                                        placeholder="Contoh: Hotel Fortuna Grande">

                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Link Google Maps</label>
                                    <input type="url"
                                        name="google_maps_url"
                                        class="form-control"
                                        value="{{ old('google_maps_url', $event->google_maps_url) }}">
                                </div>
                                <div class="col-md-3">

                                    <label class="form-label">
                                        Harga Tiket
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">
                                            Rp
                                        </span>

                                        <input type="number"
                                            name="price"
                                            id="price"
                                            class="form-control"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('price', $event->price ?? 0) }}"
                                            placeholder="0">

                                    </div>

                                    <div class="form-hint">
                                        Untuk event gratis otomatis Rp 0.
                                    </div>

                                </div>
                                <div class="col-md-3">

                                    <label class="form-label">
                                        Kuota Peserta
                                    </label>

                                    <input type="number"
                                        name="quota"
                                        class="form-control"
                                        min="1"
                                        value="{{ old('quota', $event->quota) }}"
                                        placeholder="Tidak terbatas">

                                </div>

                            </div>

                            <div class="mb-4">

                                <h4 class="mb-1">
                                    Audience & Publikasi
                                </h4>

                                <div class="text-secondary small">
                                    Tentukan siapa yang dapat mengikuti event dan status publikasinya.
                                </div>

                            </div>

                            <div class="row g-3 mb-4">

                                {{-- Audience --}}
                                <div class="col-md-6">

                                    <label class="form-label required">
                                        Audience
                                    </label>

                                    <select name="audience_type"
                                            class="form-select select2"
                                            required>

                                        <option value="public"
                                            {{ old('audience_type', $event->audience_type) === 'public' ? 'selected' : '' }}>
                                            Umum
                                        </option>

                                        <option value="gender"
                                            {{ old('audience_type', $event->audience_type) === 'gender' ? 'selected' : '' }}>
                                            Berdasarkan Gender
                                        </option>

                                        <option value="age"
                                            {{ old('audience_type', $event->audience_type) === 'age' ? 'selected' : '' }}>
                                            Berdasarkan Usia
                                        </option>

                                    </select>

                                </div>


                                {{-- Publish --}}
                                <div class="col-md-6">

                                    <label class="form-label required">
                                        Status Publikasi
                                    </label>

                                    <select name="is_published"
                                            class="form-select select2"
                                            required>

                                        <option value="1"
                                            {{ old(
                                                'is_published',
                                                $event->is_published ? '1' : '0'
                                            ) === '1' ? 'selected' : '' }}>
                                            Ya, Publish
                                        </option>

                                        <option value="0"
                                            {{ old(
                                                'is_published',
                                                $event->is_published ? '1' : '0'
                                            ) === '0' ? 'selected' : '' }}>
                                            Belum Publish
                                        </option>

                                    </select>

                                </div>

                            </div>

                            <div class="mb-4">

                                <h4 class="mb-1">
                                    Media Event
                                </h4>

                                <div class="text-secondary small">
                                    Kelola poster, thumbnail, video YouTube, dan galeri event.
                                </div>

                            </div>

                            <div class="row g-4 mb-4">

                                {{-- Poster --}}
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Poster
                                    </label>

                                    <div class="media-preview-box mb-2"
                                        id="posterPreviewBox">

                                        @if($event->poster)

                                            <img src="{{ Storage::url($event->poster) }}"
                                                alt="Poster {{ $event->name }}"
                                                id="posterPreviewImage"
                                                class="media-preview-image">

                                        @else

                                            <div class="media-preview-empty"
                                                id="posterPreviewEmpty">

                                                <i class="ti ti-photo-off"></i>

                                                <span>
                                                    Belum ada poster
                                                </span>

                                            </div>

                                        @endif

                                    </div>

                                    <input type="file"
                                        name="poster"
                                        id="poster"
                                        class="form-control"
                                        accept="image/jpeg,image/png,image/webp">

                                    <div class="form-hint">
                                        Kosongkan jika tidak ingin mengganti poster.
                                        Maksimal 2 MB.
                                    </div>

                                </div>


                                {{-- Thumbnail --}}
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Thumbnail
                                    </label>

                                    <div class="media-preview-box mb-2"
                                        id="thumbnailPreviewBox">

                                        @if($event->thumbnail)

                                            <img src="{{ Storage::url($event->thumbnail) }}"
                                                alt="Thumbnail {{ $event->name }}"
                                                id="thumbnailPreviewImage"
                                                class="media-preview-image">

                                        @else

                                            <div class="media-preview-empty"
                                                id="thumbnailPreviewEmpty">

                                                <i class="ti ti-photo-off"></i>

                                                <span>
                                                    Belum ada thumbnail
                                                </span>

                                            </div>

                                        @endif

                                    </div>

                                    <input type="file"
                                        name="thumbnail"
                                        id="thumbnail"
                                        class="form-control"
                                        accept="image/jpeg,image/png,image/webp">

                                    <div class="form-hint">
                                        Kosongkan jika tidak ingin mengganti thumbnail.
                                        Maksimal 2 MB.
                                    </div>

                                </div>

                            </div>

                            <div class="mb-4">

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Video YouTube</label>

                                    <button type="button"
                                            class="btn btn-primary btn-sm"
                                            id="addYoutubeButton">
                                        <i class="ti ti-plus me-1"></i>
                                        Tambah Video
                                    </button>
                                </div>

                                <div id="youtubeLinksContainer">

                                    @php
                                        $oldYoutubeLinks = old('youtube_links');

                                        if ($oldYoutubeLinks !== null) {
                                            $editYoutubeLinks = $oldYoutubeLinks;
                                        } else {
                                            $editYoutubeLinks = $event->youtubeLinks
                                                ->sortBy('sort_order')
                                                ->values()
                                                ->map(function ($link) {
                                                    return [
                                                        'id'    => $link->id,
                                                        'url'   => $link->url,
                                                        'title' => $link->title ?? '',
                                                    ];
                                                })
                                                ->toArray();
                                        }
                                    @endphp

                                    @if(count($editYoutubeLinks))

                                        @foreach($editYoutubeLinks as $index => $link)

                                            <div class="youtube-link-card mb-2 p-2 border rounded" data-youtube-index="{{ $index }}">

                                                {{-- hidden id, kalau ada (khusus edit) --}}

                                                <div class="row g-2 align-items-end">

                                                    <div class="col-md-6">
                                                        <label class="form-label small mb-1">Link YouTube</label>
                                                        <input type="url"
                                                            name="youtube_links[{{ $index }}][url]"
                                                            class="form-control form-control-sm youtube-url-input"
                                                            value="{{ $link['url'] ?? '' }}"
                                                            placeholder="https://www.youtube.com/watch?v=...">
                                                    </div>

                                                    <div class="col-md-5">
                                                        <label class="form-label small mb-1">Judul (opsional)</label>
                                                        <input type="text"
                                                            name="youtube_links[{{ $index }}][title]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $link['title'] ?? '' }}"
                                                            placeholder="Contoh: Cuplikan Sesi 1">
                                                    </div>

                                                    <div class="col-md-1">
                                                        <button type="button"
                                                                class="btn btn-sm btn-danger w-100 youtube-remove-btn"
                                                                title="Hapus video">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </div>

                                                    {{-- BARU: preview per kartu --}}
                                                    <div class="col-12 mt-2 youtube-preview-slot d-none">
                                                        <div class="youtube-link-preview">
                                                            <div class="preview-frame-wrapper">
                                                                <iframe class="youtube-preview-frame"
                                                                        src=""
                                                                        title="Preview"
                                                                        frameborder="0"
                                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                                        allowfullscreen>
                                                                </iframe>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>

                                        @endforeach

                                    @else

                                        <div id="youtubeLinksEmptyState" class="event-gallery-empty">
                                            <i class="ti ti-brand-youtube"></i>
                                            <div class="fw-semibold mt-2">Belum ada video</div>
                                            <div class="text-secondary small">
                                                Klik "Tambah Video" untuk menambahkan link YouTube.
                                            </div>
                                        </div>

                                    @endif

                                </div>

                            </div>

                            <div class="mb-4">

                                <div class="d-flex flex-column flex-sm-row
                                            justify-content-between
                                            align-items-sm-center
                                            gap-2 mb-3">

                                    <div>

                                        <h5 class="mb-1">
                                            Gallery Event
                                        </h5>

                                        <div class="text-secondary small">
                                            Kelola foto dokumentasi event.
                                        </div>

                                    </div>

                                    <button type="button"
                                            class="btn btn-primary"
                                            id="addGalleryButton">

                                        <i class="ti ti-plus me-1"></i>
                                        Tambah Foto

                                    </button>

                                </div>


                                {{-- Existing Gallery --}}
                                <div id="existingGalleryContainer">

                                    @if($event->galleries && $event->galleries->count())

                                        <div class="event-gallery-edit-grid">

                                            @foreach($event->galleries as $gallery)

                                                <div class="event-gallery-card"
                                                    data-gallery-id="{{ $gallery->id }}">

                                                    <div class="event-gallery-image-wrapper">

                                                        <img src="{{ Storage::url($gallery->image) }}"
                                                            alt="{{ $gallery->caption ?? 'Gallery Event' }}"
                                                            class="event-gallery-edit-image">

                                                        <button type="button"
                                                                class="event-gallery-delete"
                                                                data-gallery-id="{{ $gallery->id }}"
                                                                title="Hapus foto">

                                                            <i class="ti ti-trash"></i>

                                                        </button>

                                                    </div>

                                                    <div class="p-2">

                                                        <input type="text"
                                                            name="gallery_captions[{{ $gallery->id }}]"
                                                            class="form-control form-control-sm"
                                                            value="{{ old(
                                                                'gallery_captions.' . $gallery->id,
                                                                $gallery->caption
                                                            ) }}"
                                                            placeholder="Caption foto">

                                                    </div>

                                                    {{-- Hidden delete field akan dibuat oleh JS --}}

                                                </div>

                                            @endforeach

                                        </div>

                                    @else

                                        <div class="event-gallery-empty"
                                            id="existingGalleryEmpty">

                                            <i class="ti ti-photo-off"></i>

                                            <div class="fw-semibold mt-2">
                                                Belum ada foto gallery
                                            </div>

                                            <div class="text-secondary small">
                                                Tambahkan foto dokumentasi event.
                                            </div>

                                        </div>

                                    @endif

                                </div>
                                <div id="deletedGalleryContainer"></div>
                                <div id="newGalleryContainer" class="mt-3">
                                </div>

                            </div>

                            {{-- Materi Event --}}
                            <div class="mb-4">

                                <div class="d-flex flex-column flex-sm-row
                                            justify-content-between
                                            align-items-sm-center
                                            gap-2 mb-3">

                                    <div>

                                        <h5 class="mb-1">
                                            Materi Event
                                        </h5>

                                        <div class="text-secondary small">
                                            Upload materi dalam bentuk PDF atau gambar (maks. 10 MB per file).
                                        </div>

                                    </div>

                                    <button type="button"
                                            class="btn btn-primary"
                                            id="addMaterialButton">

                                        <i class="ti ti-plus me-1"></i>
                                        Tambah Materi

                                    </button>

                                </div>

                                {{-- Existing Materials --}}
                                <div id="existingMaterialContainer">

                                    @if($event->materials && $event->materials->count())

                                        @foreach($event->materials as $material)

                                            @php
                                                $matExt = strtolower(pathinfo($material->file, PATHINFO_EXTENSION));
                                                $matIsImage = in_array($matExt, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                            @endphp

                                            <div class="material-existing-item border rounded p-2 mb-2"
                                                data-material-id="{{ $material->id }}">

                                                <div class="d-flex align-items-center gap-3">

                                                    @if($matIsImage)
                                                        <img src="{{ Storage::url($material->file) }}"
                                                            alt="{{ $material->title }}"
                                                            class="rounded flex-shrink-0"
                                                            style="width:48px;height:48px;object-fit:cover;">
                                                    @else
                                                        <span class="avatar bg-red-lt flex-shrink-0">
                                                            <i class="ti ti-file-type-pdf fs-2"></i>
                                                        </span>
                                                    @endif

                                                    <div class="flex-fill">
                                                        <input type="text"
                                                            name="material_titles[{{ $material->id }}]"
                                                            class="form-control form-control-sm mb-1"
                                                            value="{{ old('material_titles.' . $material->id, $material->title) }}"
                                                            placeholder="Judul materi">

                                                        <a href="{{ Storage::url($material->file) }}"
                                                            target="_blank"
                                                            class="small text-secondary">
                                                            <i class="ti ti-external-link me-1"></i>{{ basename($material->file) }}
                                                        </a>
                                                    </div>

                                                    <button type="button"
                                                            class="btn btn-sm btn-danger material-delete-btn"
                                                            data-material-id="{{ $material->id }}"
                                                            title="Hapus materi">
                                                        <i class="ti ti-trash"></i>
                                                    </button>

                                                </div>

                                            </div>

                                        @endforeach

                                    @else

                                        <div class="event-gallery-empty"
                                            id="existingMaterialEmpty">

                                            <i class="ti ti-file-off"></i>

                                            <div class="fw-semibold mt-2">
                                                Belum ada materi
                                            </div>

                                            <div class="text-secondary small">
                                                Klik "Tambah Materi" untuk mengunggah PDF atau gambar.
                                            </div>

                                        </div>

                                    @endif

                                </div>

                                <div id="deletedMaterialContainer"></div>
                                <div id="newMaterialContainer" class="mt-2"></div>

                            </div>

                            <div class="mb-4">
                                <div class="d-flex flex-column flex-sm-row
                                            justify-content-between
                                            align-items-sm-center
                                            gap-2 mb-3">

                                    <div>
                                        <h4 class="mb-1">Rundown Event</h4>
                                        <div class="text-secondary small">
                                            Susunan acara berdasarkan waktu pelaksanaan event.
                                        </div>
                                    </div>

                                    <button type="button"
                                            class="btn btn-primary"
                                            id="addRundownButton">
                                        <i class="ti ti-plus me-1"></i>
                                        Tambah Rundown
                                    </button>
                                </div>

                                <div id="newRundownContainer">

                                    @php
                                        $oldRundowns = old('rundowns');

                                        if ($oldRundowns !== null) {
                                            $editRundowns = $oldRundowns;
                                        } else {
                                            $editRundowns = $event->rundowns
                                                ->sortBy(function ($rundown) {
                                                    return [
                                                        $rundown->rundown_date,
                                                        $rundown->start_time,
                                                    ];
                                                })
                                                ->values()
                                                ->map(function ($rundown) {
                                                    return [
                                                        'id'           => $rundown->id,
                                                        'rundown_date' => $rundown->rundown_date
                                                            ? \Carbon\Carbon::parse($rundown->rundown_date)->format('Y-m-d')
                                                            : '',
                                                        'start_time'   => $rundown->start_time
                                                            ? \Carbon\Carbon::parse($rundown->start_time)->format('H:i')
                                                            : '',
                                                        'end_time'     => $rundown->end_time
                                                            ? \Carbon\Carbon::parse($rundown->end_time)->format('H:i')
                                                            : '',
                                                        'activity'     => $rundown->activity ?? '',
                                                        'speaker'      => $rundown->speaker ?? '',
                                                        'location'     => $rundown->location ?? '',
                                                    ];
                                                })
                                                ->toArray();
                                        }
                                    @endphp


                                    @if(count($editRundowns))

                                        @foreach($editRundowns as $index => $rundown)

                                            <div class="rundown-create-card mb-2 p-2 border rounded"
                                                data-rundown-index="{{ $index }}">

                                                @if(!empty($rundown['id']))
                                                    <input type="hidden"
                                                        name="rundowns[{{ $index }}][id]"
                                                        value="{{ $rundown['id'] }}">
                                                @endif

                                                <div class="row g-2 align-items-end">

                                                    <div class="col-md-2">
                                                        <label class="form-label small mb-1">
                                                            Tanggal
                                                        </label>

                                                        <input type="date"
                                                            name="rundowns[{{ $index }}][rundown_date]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $rundown['rundown_date'] ?? '' }}">
                                                    </div>

                                                    <div class="col-md-1">
                                                        <label class="form-label small mb-1">
                                                            Mulai
                                                        </label>

                                                        <input type="time"
                                                            name="rundowns[{{ $index }}][start_time]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $rundown['start_time'] ?? '' }}">
                                                    </div>

                                                    <div class="col-md-1">
                                                        <label class="form-label small mb-1">
                                                            Selesai
                                                        </label>

                                                        <input type="time"
                                                            name="rundowns[{{ $index }}][end_time]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $rundown['end_time'] ?? '' }}">
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="form-label small mb-1">
                                                            Aktivitas
                                                        </label>

                                                        <input type="text"
                                                            name="rundowns[{{ $index }}][activity]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $rundown['activity'] ?? '' }}"
                                                            placeholder="Contoh: Registrasi Peserta">
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label class="form-label small mb-1">
                                                            Pembicara/MC
                                                        </label>

                                                        <input type="text"
                                                            name="rundowns[{{ $index }}][speaker]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $rundown['speaker'] ?? '' }}"
                                                            placeholder="Nama pembicara / MC">
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label class="form-label small mb-1">
                                                            Lokasi
                                                        </label>

                                                        <input type="text"
                                                            name="rundowns[{{ $index }}][location]"
                                                            class="form-control form-control-sm"
                                                            value="{{ $rundown['location'] ?? '' }}"
                                                            placeholder="Lokasi">
                                                    </div>

                                                    <div class="col-md-1">
                                                        <button type="button"
                                                                class="btn btn-sm btn-danger w-100 rundown-remove-btn"
                                                                title="Hapus rundown">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </div>

                                                </div>

                                            </div>

                                        @endforeach

                                    @else

                                        <div id="rundownEmptyState"
                                            class="event-gallery-empty">

                                            <i class="ti ti-list-details"></i>

                                            <div class="fw-semibold mt-2">
                                                Belum ada rundown
                                            </div>

                                            <div class="text-secondary small">
                                                Klik "Tambah Rundown" untuk menambahkan susunan acara.
                                            </div>

                                        </div>

                                    @endif

                                </div>
                            </div>

                            <div class="mb-4">

                                <div class="d-flex flex-column flex-sm-row
                                            justify-content-between
                                            align-items-sm-center
                                            gap-2 mb-3">

                                    <div>
                                        <h4 class="mb-1">FAQ Event</h4>

                                        <div class="text-secondary small">
                                            Pertanyaan dan jawaban yang sering ditanyakan peserta.
                                        </div>
                                    </div>

                                    <button type="button"
                                            class="btn btn-primary"
                                            id="addFaqButton">

                                        <i class="ti ti-plus me-1"></i>

                                        Tambah FAQ
                                    </button>
                                </div>

                                <div id="faqContainer">

                                    @php

                                        $oldFaqs = old('faqs');

                                        if ($oldFaqs !== null) {

                                            $editFaqs = $oldFaqs;

                                        } else {

                                            $editFaqs = $event->faqs
                                                ->sortBy('sort_order')
                                                ->values()
                                                ->map(function ($faq) {

                                                    return [
                                                        'id'         => $faq->id,
                                                        'question'  => $faq->question,
                                                        'answer'    => $faq->answer,
                                                        'sort_order'=> $faq->sort_order,
                                                    ];

                                                })
                                                ->toArray();
                                        }

                                    @endphp

                                    @if(count($editFaqs))

                                        @foreach($editFaqs as $index => $faq)

                                            <div class="faq-create-card mb-2 p-3 border rounded"
                                                data-faq-index="{{ $index }}">

                                                {{-- ID FAQ lama --}}
                                                @if(!empty($faq['id']))

                                                    <input type="hidden"
                                                        name="faqs[{{ $index }}][id]"
                                                        value="{{ $faq['id'] }}">

                                                @endif

                                                <input type="hidden"
                                                    name="faqs[{{ $index }}][sort_order]"
                                                    class="faq-sort-order"
                                                    value="{{ $faq['sort_order'] ?? $index }}">


                                                <div class="row g-2">
                                                    <div class="col-md-5">

                                                        <label class="form-label small mb-1">
                                                            Pertanyaan
                                                        </label>

                                                        <textarea
                                                            name="faqs[{{ $index }}][question]"
                                                            class="form-control form-control-sm"
                                                            rows="2"
                                                            placeholder="Contoh: Apakah event ini gratis?"
                                                        >{{ $faq['question'] ?? '' }}</textarea>

                                                    </div>
                                                    <div class="col-md-6">

                                                        <label class="form-label small mb-1">
                                                            Jawaban
                                                        </label>

                                                        <textarea name="faqs[{{ $index }}][answer]"
                                                                class="form-control form-control-sm"
                                                                rows="2"
                                                                placeholder="Tuliskan jawaban FAQ">{{ $faq['answer'] ?? '' }}</textarea>

                                                    </div>

                                                    <div class="col-md-1 d-flex align-items-end">

                                                        <button type="button"
                                                                class="btn btn-sm btn-danger w-100 faq-remove-btn"
                                                                title="Hapus FAQ">

                                                            <i class="ti ti-trash"></i>

                                                        </button>

                                                    </div>

                                                </div>

                                            </div>

                                        @endforeach

                                    @else

                                        <div id="faqEmptyState"
                                            class="event-gallery-empty">

                                            <i class="ti ti-help-circle"></i>

                                            <div class="fw-semibold mt-2">
                                                Belum ada FAQ
                                            </div>

                                            <div class="text-secondary small">
                                                Klik "Tambah FAQ" untuk menambahkan pertanyaan dan jawaban.
                                            </div>

                                        </div>

                                    @endif

                                </div>

                            </div>
                            <div class="card mb-4">

                                <div class="card-header">
                                    <div>
                                        <h3 class="card-title mb-1">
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
                                        <div class="col-md-6">

                                            <label class="form-label">
                                                WhatsApp Admin
                                            </label>

                                            <div class="input-group">

                                                <span class="input-group-text">
                                                    <i class="ti ti-brand-whatsapp"></i>
                                                </span>

                                                <input type="text"
                                                    name="sponsorship_whatsapp"
                                                    class="form-control"
                                                    value="{{ old('sponsorship_whatsapp', $event->sponsorship_whatsapp) }}"
                                                    placeholder="628123456789">

                                            </div>

                                            <div class="form-hint">
                                                Nomor WhatsApp admin untuk keperluan sponsorship.
                                            </div>

                                        </div>


                                        {{-- QRIS --}}
                                        <div class="col-md-6">

                                            <label class="form-label">
                                                QRIS Dukungan Acara
                                            </label>

                                            @if($event->sponsorship_qris)

                                                <div class="mb-3">

                                                    <div class="border rounded p-2 d-inline-block bg-white">

                                                        <img src="{{ Storage::url($event->sponsorship_qris) }}"
                                                            alt="QRIS {{ $event->name }}"
                                                            class="img-fluid"
                                                            style="max-width: 220px; max-height: 220px; object-fit: contain;">

                                                    </div>

                                                </div>

                                                <div class="form-check mb-2">

                                                    <input type="checkbox"
                                                        name="remove_sponsorship_qris"
                                                        value="1"
                                                        class="form-check-input"
                                                        id="removeSponsorshipQris">

                                                    <label class="form-check-label text-danger"
                                                        for="removeSponsorshipQris">
                                                        Hapus QRIS saat menyimpan
                                                    </label>

                                                </div>

                                            @endif


                                            <input type="file"
                                                name="sponsorship_qris"
                                                class="form-control"
                                                accept="image/jpeg,image/png,image/webp">

                                            <div class="form-hint">
                                                @if($event->sponsorship_qris)
                                                    Pilih file baru jika ingin mengganti QRIS.
                                                @else
                                                    Belum ada QRIS. Upload gambar QRIS di sini.
                                                @endif

                                                Format JPG, JPEG, PNG, atau WEBP.
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            <div class="card mb-4" id="transfer-fields">

    <div class="card-header">
        <div>
            <h3 class="card-title mb-1">
                Pembayaran Tiket
            </h3>

            <div class="text-secondary small">
                Rekening tujuan transfer untuk peserta event berbayar
            </div>
        </div>
    </div>

    <div class="card-body">

        <div class="card card-sm border">

            <div class="card-body">

                <div class="d-flex align-items-center gap-3 mb-3">

                    <span class="avatar avatar-lg bg-orange-lt">
                        <i class="ti ti-building-bank fs-2"></i>
                    </span>

                    <div>
                        <div class="fw-semibold">
                            Transfer Bank
                        </div>

                        <div class="text-secondary small">
                            Rekening ini ditampilkan kepada peserta saat melakukan pembayaran.
                        </div>
                    </div>

                </div>

                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text"
                                name="transfer_bank_name"
                                class="form-control @error('transfer_bank_name') is-invalid @enderror"
                                value="{{ old('transfer_bank_name', $event->transfer_bank_name) }}"
                                aria-label="Nama bank"
                                placeholder="Contoh: Bank Syariah Indonesia">

                            <span class="input-group-text">
                                <i class="ti ti-building-bank"></i>
                            </span>
                        </div>
                        @error('transfer_bank_name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text"
                                name="transfer_account_number"
                                inputmode="numeric"
                                class="form-control @error('transfer_account_number') is-invalid @enderror"
                                value="{{ old('transfer_account_number', $event->transfer_account_number) }}"
                                aria-label="Nomor rekening"
                                placeholder="Contoh: 12345678">

                            <span class="input-group-text">
                                <i class="ti ti-credit-card"></i>
                            </span>
                        </div>
                        @error('transfer_account_number')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text"
                                name="transfer_account_holder"
                                class="form-control @error('transfer_account_holder') is-invalid @enderror"
                                value="{{ old('transfer_account_holder', $event->transfer_account_holder) }}"
                                aria-label="Atas nama"
                                placeholder="Contoh: Ruang Kembali">

                            <span class="input-group-text">
                                <i class="ti ti-user"></i>
                            </span>
                        </div>
                        @error('transfer_account_holder')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-hint">
                    Nomor rekening hanya boleh berisi angka. Wajib diisi untuk event berbayar.
                </div>

            </div>

        </div>

    </div>

</div>
                            {{-- @php $cert = $event->certificate ?? null; @endphp
                            <div class="card mb-3">
                                <div class="card-header"><h3 class="card-title">E-Certificate</h3></div>
                                <div class="card-body">

                                    <input type="hidden" name="has_certificate" value="0">
                                    <label class="form-check form-switch mb-0">
                                        <input type="checkbox" id="has_certificate" name="has_certificate" value="1"
                                            class="form-check-input"
                                            @checked((bool) old('has_certificate', $cert ? 1 : 0))>
                                        <span class="form-check-label fw-semibold">Event ini memberikan e-certificate</span>
                                    </label>

                                    <div id="certificate-fields" class="mt-3">
                                        <label class="form-label">Desain sertifikat (depan)</label>
                                        <input type="file" name="certificate_template" accept="image/png,image/jpeg" class="form-control">
                                        <div class="form-text">Kosongkan area nama di desain. Nama peserta akan ditempatkan otomatis di tengah.</div>
                                        <label class="form-label mt-3">Halaman belakang (opsional, mis. rundown / event highlight)</label>
                                        <input type="file" name="certificate_back" accept="image/png,image/jpeg" class="form-control">
                                        <div class="form-text">Tidak ada nama peserta di sisi ini, hanya ditampilkan apa adanya.</div>
                                        @if($cert?->template)
                                            <img src="{{ asset('storage/'.$cert->template) }}" class="img-fluid rounded border mt-2" style="max-height:160px" alt="">
                                            <div class="form-text">Pilih file baru hanya jika ingin mengganti desain.</div>
                                        @endif
                                        @if($cert?->back_template)
                                            <img src="{{ asset('storage/'.$cert->back_template) }}" class="img-fluid rounded border mt-2" style="max-height:160px" alt="">
                                            <div class="form-check mt-1">
                                                <input type="checkbox" name="remove_certificate_back" value="1" class="form-check-input" id="remove_certificate_back">
                                                <label for="remove_certificate_back" class="form-check-label">Hapus halaman belakang</label>
                                            </div>
                                        @endif
                                        <div class="row g-3 mt-1">
                                            <div class="col-md-3">
                                                <label class="form-label">Posisi atas (%)</label>
                                                <input type="number" name="name_top" min="0" max="100" class="form-control"
                                                    value="{{ old('name_top', $cert->name_top ?? 50) }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Posisi kiri (%)</label>
                                                <input type="number" name="name_left" min="0" max="100" class="form-control"
                                                    value="{{ old('name_left', $cert->name_left ?? 0) }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Lebar area nama (%)</label>
                                                <input type="number" name="name_width" min="10" max="100" class="form-control"
                                                    value="{{ old('name_width', $cert->name_width ?? 100) }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Ukuran huruf</label>
                                                <input type="number" name="name_size" min="12" max="100" class="form-control"
                                                    value="{{ old('name_size', $cert->name_size ?? 40) }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Warna</label>
                                                <input type="color" name="name_color" class="form-control form-control-color"
                                                    value="{{ old('name_color', $cert->name_color ?? '#000000') }}">
                                            </div>
                                        </div>
                                        <div class="form-text">Nama dipusatkan di dalam area yang dibatasi posisi kiri dan lebar.</div>
                                    </div>
                                </div>
                            </div> --}}
                            @include('events._certificate', ['cert' => $event->certificate ?? null])
                            <div class="card mb-4">
                                <div class="card-header">
                                        <div>
                                            <h3 class="card-title mb-1">
                                                Akun Keuangan Event
                                            </h3>

                                            <div class="text-secondary small">
                                                Tentukan akun yang digunakan untuk pencatatan transaksi event.
                                            </div>
                                        </div>
                                </div>

                                <div class="card-body">
                                    <div class="row g-3">

                                        {{-- AKUN KAS / BANK --}}
                                        <div class="col-md-6">
                                            <label class="form-label required">
                                                Akun Kas / Bank
                                            </label>

                                            <select name="cash_account_id"
                                                    class="form-select select2"
                                                    required>

                                                <option value="">
                                                    Pilih Akun Kas / Bank
                                                </option>

                                                @foreach($cashAccounts as $account)
                                                    <option value="{{ $account->id }}"
                                                        {{ old('cash_account_id', $event->cash_account_id) == $account->id ? 'selected' : '' }}>
                                                        {{ $account->account_code }}
                                                        - {{ $account->account_name }}
                                                    </option>
                                                @endforeach

                                            </select>

                                            <div class="form-hint">
                                                Akun yang digunakan untuk menerima pembayaran peserta.
                                            </div>

                                            @error('cash_account_id')
                                                <div class="text-danger small mt-1">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- AKUN PENDAPATAN --}}
                                        <div class="col-md-6">
                                            <label class="form-label required">
                                                Akun Pendapatan
                                            </label>

                                            <select name="income_account_id"
                                                    class="form-select select2"
                                                    required>

                                                <option value="">
                                                    Pilih Akun Pendapatan
                                                </option>

                                                @foreach($incomeAccounts as $account)
                                                    <option value="{{ $account->id }}"
                                                        {{ old('income_account_id', $event->income_account_id) == $account->id ? 'selected' : '' }}>
                                                        {{ $account->account_code }}
                                                        - {{ $account->account_name }}
                                                    </option>
                                                @endforeach

                                            </select>

                                            <div class="form-hint">
                                                Akun pendapatan khusus untuk event ini.
                                            </div>

                                            @error('income_account_id')
                                                <div class="text-danger small mt-1">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-column
                                        flex-sm-row
                                        justify-content-end
                                        gap-2
                                        pt-3
                                        border-top">

                                <a href="{{ route('events.index') }}"
                                class="btn btn-secondary">

                                    <i class="ti ti-arrow-left me-1"></i>
                                    Batal

                                </a>

                                <button type="submit"
                                        class="btn btn-primary">

                                    <i class="ti ti-device-floppy me-1"></i>
                                    Simpan Perubahan

                                </button>

                            </div>

                        </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@vite('resources/js/pages/event-faq.js')
@push('js')
<script>
    $(document).ready(function () {

        $('.select2').select2({
            width: '100%'
        });

        const $eventType = $('#event_type');
        const $price = $('#price');
        const $transferFields = $('#transfer-fields');

        function handleEventType() {

            const type = $eventType.val();

            if (type === 'free') {

                // Event gratis → harga selalu 0
                $price.val(0);

                // Disable input harga
                $price.prop('disabled', true);

            } else {

                // Event berbayar → harga bisa diisi
                $price.prop('disabled', false);

                // Jika sebelumnya 0, kosongkan agar user langsung mengisi
                if ($price.val() === '0') {
                    $price.val('');
                }
            }
            const isFree = type === 'free';
            $transferFields.toggleClass('d-none', isFree);
            $transferFields.find('input').prop('disabled', isFree);
        }
        handleEventType();
        $eventType.on('change', function () {
            handleEventType();
        });
        $('form').on('submit', function () {
            if ($eventType.val() === 'free') {
                $price.prop('disabled', false);
                $price.val(0);
            }
        });
    });
</script>
<script>

document.addEventListener('DOMContentLoaded', function () {

    const eventType = document.getElementById('event_type');
    const priceInput = document.getElementById('price');
    const posterInput = document.getElementById('poster');
    const thumbnailInput = document.getElementById('thumbnail');
    const youtubeInput = document.getElementById('youtube_url');
    const youtubePreviewContainer = document.getElementById('youtubePreviewContainer');
    const youtubePreview = document.getElementById('youtubePreview');
    const removeYoutubePreview = document.getElementById('removeYoutubePreview');
    const addGalleryButton = document.getElementById('addGalleryButton');
    const newGalleryContainer = document.getElementById('newGalleryContainer');
    const deletedGalleryContainer = document.getElementById('deletedGalleryContainer');

    function togglePrice() {

        if (!eventType || !priceInput) {
            return;
        }
        if (eventType.value === 'free') {
            priceInput.value = 0;
            priceInput.disabled = true;
            priceInput.classList.add('bg-light');
        } else {
            priceInput.disabled = false;
            priceInput.classList.remove('bg-light');
        }

    }

    if (eventType) {

        eventType.addEventListener(
            'change',
            togglePrice
        );

        togglePrice();

    }

    function previewImage(input, previewBox, imageId, emptyId) {

        if (!input || !previewBox) {
            return;
        }

        input.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                this.value = '';

                alert('File harus berupa gambar.');

                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                let image = document.getElementById(imageId);

                if (!image) {

                    image = document.createElement('img');

                    image.id = imageId;

                    image.className = 'media-preview-image';

                    previewBox.innerHTML = '';

                    previewBox.appendChild(image);

                }

                image.src = event.target.result;

            };

            reader.readAsDataURL(file);

        });

    }
    previewImage(posterInput, document.getElementById('posterPreviewBox'), 'posterPreviewImage', 'posterPreviewEmpty');
    previewImage(thumbnailInput, document.getElementById('thumbnailPreviewBox'), 'thumbnailPreviewImage', 'thumbnailPreviewEmpty');
    document
        .querySelectorAll('.event-gallery-delete')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    const galleryId = this.dataset.galleryId;

                    const card =
                        document.querySelector(
                            '.event-gallery-card[data-gallery-id="' +
                            galleryId +
                            '"]'
                        );

                    if (!card) {
                        return;
                    }

                    if (card.classList.contains('is-deleted')) {

                        card.classList.remove('is-deleted');

                        const hiddenInput =
                            document.querySelector(
                                'input[name="delete_gallery_ids[]"][value="' +
                                galleryId +
                                '"]'
                            );

                        if (hiddenInput) {
                            hiddenInput.remove();
                        }

                        this.innerHTML =
                            '<i class="ti ti-trash"></i>';

                        return;
                    }

                    card.classList.add('is-deleted');

                    this.innerHTML = '<i class="ti ti-arrow-back-up"></i>';

                    const hiddenInput = document.createElement('input');

                    hiddenInput.type = 'hidden';

                    hiddenInput.name = 'delete_gallery_ids[]';

                    hiddenInput.value = galleryId;

                    deletedGalleryContainer.appendChild(hiddenInput);

                }
            );

        });

    if (addGalleryButton) {

        addGalleryButton.addEventListener(
            'click',
            function () {

                const input = document.createElement('input');

                input.type = 'file';

                input.name = 'gallery_images[]';

                input.accept = 'image/jpeg,image/png,image/webp';

                input.multiple = true;

                input.className = 'd-none';

                document.body.appendChild(input);

                input.addEventListener(
                    'change',
                    function () {

                        const files = Array.from(this.files);

                        if (!files.length) {
                            input.remove();
                            return;
                        }

                        let wrapper = document.querySelector('#newGalleryPreviewList');
                        if (!wrapper) {

                            wrapper = document.createElement('div');

                            wrapper.id = 'newGalleryPreviewList';

                            wrapper.className = 'new-gallery-list';

                            newGalleryContainer.appendChild(wrapper);

                        }


                        files.forEach(function (file) {

                            if (
                                !file.type.startsWith(
                                    'image/'
                                )
                            ) {
                                return;
                            }

                            const reader = new FileReader();

                            reader.onload =
                                function (event) {

                                    const item = document.createElement('div');

                                    item.className = 'new-gallery-item';

                                    const image = document.createElement('img');

                                    image.src = event.target.result;

                                    image.className = 'new-gallery-preview';

                                    const removeButton = document.createElement('button');

                                    removeButton.type = 'button';

                                    removeButton.className = 'new-gallery-remove';

                                    removeButton.innerHTML = '<i class="ti ti-x"></i>';

                                    removeButton.addEventListener('click', function () {
                                            item.remove();
                                            if (!wrapper.children.length) {
                                                wrapper.remove();
                                            }
                                        }
                                    );

                                    item.appendChild(image);

                                    item.appendChild(removeButton);

                                    wrapper.appendChild(item);

                                };

                            reader.readAsDataURL(file);

                        });

                        newGalleryContainer.appendChild(input);

                    }
                );

                input.click();

            }
        );

    }

});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const addMaterialButton = document.getElementById('addMaterialButton');
    const newMaterialContainer = document.getElementById('newMaterialContainer');
    const deletedMaterialContainer = document.getElementById('deletedMaterialContainer');
    const MAX_MATERIAL_SIZE = 10 * 1024 * 1024;
    let materialIndex = 0;

    // Hapus materi yang sudah ada
    document.querySelectorAll('.material-delete-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!confirm('Hapus materi ini?')) {
                return;
            }

            const id = this.dataset.materialId;
            const row = document.querySelector('.material-existing-item[data-material-id="' + id + '"]');

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'delete_material_ids[]';
            hidden.value = id;
            deletedMaterialContainer.appendChild(hidden);

            if (row) {
                row.remove();
            }
        });
    });

    // Tambah baris upload materi baru
    if (addMaterialButton) {
        addMaterialButton.addEventListener('click', function () {

            const emptyState = document.getElementById('existingMaterialEmpty');
            if (emptyState) {
                emptyState.remove();
            }

            const index = materialIndex++;
            const row = document.createElement('div');
            row.className = 'material-new-item border rounded p-2 mb-2';
            row.innerHTML =
                '<div class="row g-2 align-items-center">' +
                    '<div class="col-12 col-md-5">' +
                        '<input type="text" name="materials[' + index + '][title]" ' +
                            'class="form-control form-control-sm" placeholder="Judul materi">' +
                    '</div>' +
                    '<div class="col-10 col-md-6">' +
                        '<input type="file" name="materials[' + index + '][file]" ' +
                            'class="form-control form-control-sm" ' +
                            'accept="application/pdf,image/jpeg,image/png,image/webp">' +
                    '</div>' +
                    '<div class="col-2 col-md-1 text-end">' +
                        '<button type="button" class="btn btn-sm btn-danger material-new-remove" title="Batal">' +
                            '<i class="ti ti-x"></i>' +
                        '</button>' +
                    '</div>' +
                '</div>';

            const fileInput = row.querySelector('input[type="file"]');
            fileInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file && file.size > MAX_MATERIAL_SIZE) {
                    alert('Ukuran file maksimal 10 MB.');
                    this.value = '';
                }
            });

            row.querySelector('.material-new-remove').addEventListener('click', function () {
                row.remove();
            });

            newMaterialContainer.appendChild(row);
        });
    }

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('newRundownContainer');
    const addButton = document.getElementById('addRundownButton');
    const form = container ? container.closest('form') : null;

    if (!container || !addButton || !form) {
        return;
    }

    let rundownIndex = getNextIndex();

    function getNextIndex() {

        const cards = container.querySelectorAll(
            '.rundown-create-card'
        );

        let maxIndex = -1;

        cards.forEach(card => {

            const index = parseInt(
                card.dataset.rundownIndex,
                10
            );

            if (!isNaN(index) && index > maxIndex) {
                maxIndex = index;
            }
        });

        return maxIndex + 1;
    }

    function removeEmptyState() {

        const emptyState = document.getElementById('rundownEmptyState');

        if (emptyState) {
            emptyState.remove();
        }
    }


    function showEmptyState() {

        const cards = container.querySelectorAll('.rundown-create-card');

        if (cards.length > 0) {
            return;
        }

        if (
            document.getElementById('rundownEmptyState')
        ) {
            return;
        }

        const emptyState = document.createElement('div');

        emptyState.id = 'rundownEmptyState';

        emptyState.className = 'event-gallery-empty';

        emptyState.innerHTML = `
            <i class="ti ti-list-details"></i>

            <div class="fw-semibold mt-2">
                Belum ada rundown
            </div>

            <div class="text-secondary small">
                Klik "Tambah Rundown" untuk menambahkan susunan acara.
            </div>
        `;

        container.appendChild(emptyState);
    }
    function createRundown(index) {

        const card = document.createElement('div');

        card.className = 'rundown-create-card mb-2 p-2 border rounded';

        card.dataset.rundownIndex = index;

        card.innerHTML = `
            <div class="row g-2 align-items-end">

                <div class="col-md-2">
                    <label class="form-label small mb-1">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="rundowns[${index}][rundown_date]"
                        class="form-control form-control-sm"
                    >
                </div>

                <div class="col-md-1">
                    <label class="form-label small mb-1">
                        Mulai
                    </label>

                    <input
                        type="time"
                        name="rundowns[${index}][start_time]"
                        class="form-control form-control-sm"
                    >
                </div>

                <div class="col-md-1">
                    <label class="form-label small mb-1">
                        Selesai
                    </label>

                    <input
                        type="time"
                        name="rundowns[${index}][end_time]"
                        class="form-control form-control-sm"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label small mb-1">
                        Aktivitas
                    </label>

                    <input
                        type="text"
                        name="rundowns[${index}][activity]"
                        class="form-control form-control-sm"
                        placeholder="Contoh: Registrasi Peserta"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label small mb-1">
                        Pembicara/MC
                    </label>

                    <input
                        type="text"
                        name="rundowns[${index}][speaker]"
                        class="form-control form-control-sm"
                        placeholder="Nama pembicara / MC"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label small mb-1">
                        Lokasi
                    </label>

                    <input
                        type="text"
                        name="rundowns[${index}][location]"
                        class="form-control form-control-sm"
                        placeholder="Lokasi"
                    >
                </div>

                <div class="col-md-1">

                    <button
                        type="button"
                        class="btn btn-sm btn-danger w-100 rundown-remove-btn"
                        title="Hapus rundown"
                    >
                        <i class="ti ti-trash"></i>
                    </button>

                </div>

            </div>
        `;

        return card;
    }

    addButton.addEventListener(
        'click',
        function () {
            removeEmptyState();
            const card = createRundown(rundownIndex);
            container.appendChild(card);
            rundownIndex++;
        }
    );

    container.addEventListener(
        'click',
        function (event) {

            const removeButton =
                event.target.closest(
                    '.rundown-remove-btn'
                );

            if (!removeButton) {
                return;
            }

            const card =
                removeButton.closest(
                    '.rundown-create-card'
                );

            if (!card) {
                return;
            }

            const idInput =
                card.querySelector(
                    'input[type="hidden"][name$="[id]"]'
                );

            if (
                idInput &&
                idInput.value
            ) {

                const deleteInput = document.createElement('input');

                deleteInput.type = 'hidden';

                deleteInput.name = 'delete_rundown_ids[]';

                deleteInput.value = idInput.value;

                form.appendChild(deleteInput);
            }

            card.remove();

            showEmptyState();
        }
    );

});
</script>
<script>
const addYoutubeButton = document.getElementById('addYoutubeButton');
const youtubeLinksContainer = document.getElementById('youtubeLinksContainer');

let youtubeIndex =
    youtubeLinksContainer
        ? youtubeLinksContainer.querySelectorAll('.youtube-link-card').length
        : 0;

function createYoutubeCard() {
    if (!youtubeLinksContainer) return;

    const emptyState = document.getElementById('youtubeLinksEmptyState');
    if (emptyState) emptyState.remove();

    const index = youtubeIndex++;

    const card = document.createElement('div');
    card.className = 'youtube-link-card mb-2 p-2 border rounded';
    card.dataset.youtubeIndex = index;

    card.innerHTML = `
        <div class="row g-2 align-items-end">

            <div class="col-md-6">
                <label class="form-label small mb-1">Link YouTube</label>
                <input type="url"
                    name="youtube_links[${index}][url]"
                    class="form-control form-control-sm youtube-url-input"
                    placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <div class="col-md-5">
                <label class="form-label small mb-1">Judul (opsional)</label>
                <input type="text"
                    name="youtube_links[${index}][title]"
                    class="form-control form-control-sm"
                    placeholder="Contoh: Cuplikan Sesi 1">
            </div>

            <div class="col-md-1">
                <button type="button"
                        class="btn btn-sm btn-danger w-100 youtube-remove-btn"
                        title="Hapus video">
                    <i class="ti ti-trash"></i>
                </button>
            </div>

            <div class="col-12 mt-2 youtube-preview-slot d-none">
                <div class="youtube-link-preview">
                    <div class="preview-frame-wrapper">
                        <iframe class="youtube-preview-frame"
                                src=""
                                title="Preview"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>

        </div>
    `;

    youtubeLinksContainer.appendChild(card);
}

if (addYoutubeButton) {
    addYoutubeButton.addEventListener('click', createYoutubeCard);
}

if (youtubeLinksContainer) {
    youtubeLinksContainer.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.youtube-remove-btn');
        if (!removeButton) return;

        removeButton.closest('.youtube-link-card')?.remove();
        renderYoutubeEmptyState();
    });
}
function parseYoutubeEmbedUrl(url) {
    if (!url) return null;

    try {
        const parsed = new URL(url.trim());

        if (parsed.hostname.includes('youtube.com') && parsed.searchParams.get('v')) {
            return 'https://www.youtube.com/embed/' + parsed.searchParams.get('v');
        }

        if (parsed.hostname.includes('youtu.be')) {
            const id = parsed.pathname.replace('/', '');
            if (id) return 'https://www.youtube.com/embed/' + id;
        }

        if (parsed.pathname.includes('/shorts/')) {
            const id = parsed.pathname.split('/shorts/')[1];
            if (id) return 'https://www.youtube.com/embed/' + id;
        }
    } catch (e) {
        return null;
    }

    return null;
}

function updateCardPreview(cardEl) {
    const input = cardEl.querySelector('.youtube-url-input');
    const slot = cardEl.querySelector('.youtube-preview-slot');
    const frame = cardEl.querySelector('.youtube-preview-frame');

    if (!input || !slot || !frame) return;

    const embedUrl = parseYoutubeEmbedUrl(input.value);

    if (embedUrl) {
        frame.src = embedUrl;
        slot.classList.remove('d-none');
    } else {
        frame.src = '';
        slot.classList.add('d-none');
    }
}

// delegasi: pantau perubahan di semua input url, termasuk yang ditambah belakangan
if (youtubeLinksContainer) {
    youtubeLinksContainer.addEventListener('input', function (event) {
        if (!event.target.classList.contains('youtube-url-input')) return;

        const card = event.target.closest('.youtube-link-card');
        if (card) updateCardPreview(card);
    });

    // render preview awal buat kartu yang udah ada isinya (dari old()/DB pas edit)
    youtubeLinksContainer
        .querySelectorAll('.youtube-link-card')
        .forEach(updateCardPreview);
}
function renderYoutubeEmptyState() {
    if (!youtubeLinksContainer) return;

    if (youtubeLinksContainer.querySelectorAll('.youtube-link-card').length === 0) {
        youtubeLinksContainer.innerHTML = `
            <div id="youtubeLinksEmptyState" class="event-gallery-empty">
                <i class="ti ti-brand-youtube"></i>
                <div class="fw-semibold mt-2">Belum ada video</div>
                <div class="text-secondary small">
                    Klik "Tambah Video" untuk menambahkan link YouTube.
                </div>
            </div>
        `;
    }
}
</script>
@endpush