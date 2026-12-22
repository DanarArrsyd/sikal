@props(['data'])

{{-- Data singkat berlabel, dua pasang per baris. --}}
<dl {{ $attributes->class('grid grid-cols-2 gap-x-8 gap-y-0.5 tabular-nums') }}>
    @foreach ($data as $label => $nilai)
        <div class="grid grid-cols-[7.5rem_minmax(0,1fr)]">
            <dt>{{ $label }}</dt>
            <dd class="font-medium">: {{ $nilai }}</dd>
        </div>
    @endforeach
</dl>
