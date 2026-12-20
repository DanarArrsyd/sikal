@php
    $jenis = [
        'success' => 'border-aman-line bg-aman-bg',
        'error' => 'border-overdue-line bg-overdue-bg',
    ];
@endphp

@foreach ($jenis as $kunci => $warna)
    @if (session($kunci))
        <div role="status" data-dismissible class="mb-6 flex items-start justify-between gap-4 rounded-lg border px-4 py-3 text-ink print:hidden {{ $warna }}">
            <p>{{ session($kunci) }}</p>
            <button type="button" data-dismiss class="shrink-0 text-label font-medium text-ink underline-offset-4 hover:underline">Tutup</button>
        </div>
    @endif
@endforeach
