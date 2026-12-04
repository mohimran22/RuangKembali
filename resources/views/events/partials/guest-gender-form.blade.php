@php $compact = $compact ?? false; @endphp

<form action="{{ route('events.registrations.gender', [$event->slug, $registration->id]) }}"
      method="POST"
      class="d-inline-flex flex-wrap gap-1 align-items-center">
    @csrf
    @method('PATCH')

    @unless($compact)
        <span class="badge bg-orange-lt">Peserta tamu</span>
    @endunless

    <button type="submit" name="gender" value="1"
            class="btn btn-sm btn-outline-primary" title="Laki-laki">
        <i class="ti ti-gender-male"></i>{{ $compact ? ' L' : ' Laki-laki' }}
    </button>

    <button type="submit" name="gender" value="2"
            class="btn btn-sm btn-outline-pink" title="Perempuan">
        <i class="ti ti-gender-female"></i>{{ $compact ? ' P' : ' Perempuan' }}
    </button>
</form>