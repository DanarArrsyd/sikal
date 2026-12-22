@props([
    'name',
    'label',
    'type' => 'text',
    'required' => false,
    'help' => null,
    'value' => null,
    'options' => [],
    'placeholder' => null,
    'icon' => null,
])

@php
    $id = $attributes->get('id', $name);
    $pesanError = ($errors ?? null)?->first($name);
    $idBantu = $help ? $id.'-bantu' : null;
    $idError = $pesanError ? $id.'-error' : null;
    $describedBy = trim($idBantu.' '.$idError) ?: null;
    $nilai = old($name, $value);
    // Opsi berupa daftar biasa memakai teksnya sebagai value.
    $pilihan = array_is_list($options) ? array_combine($options, $options) : $options;

    // required HTML sengaja tidak dipakai: validasi browser akan mendahului pesan
    // Indonesia dari server. Penanda wajib cukup aria-required + teks "(wajib)".
    $kontrol = $attributes->except(['id', 'class'])->merge([
        'id' => $id,
        'name' => $name,
        'aria-required' => $required ? 'true' : null,
        'aria-invalid' => $pesanError ? 'true' : null,
        'aria-describedby' => $describedBy,
    ])->class([
        'block w-full rounded-md border bg-surface px-3 text-body text-ink transition-colors duration-150',
        'border-danger' => $pesanError,
        'border-line-strong' => ! $pesanError,
    ]);
@endphp

<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="block text-label font-medium text-ink">
        {{ $label }}
        @if ($required)
            <span class="font-normal text-muted">(wajib)</span>
        @endif
    </label>

    <div class="relative mt-1">
        @if ($type === 'select')
            <select {{ $kontrol->class('pilihan h-9') }}>
                @if ($placeholder)
                    <option value="">{{ $placeholder }}</option>
                @endif
                @foreach ($pilihan as $nilaiOpsi => $teksOpsi)
                    <option value="{{ $nilaiOpsi }}" @selected((string) $nilai === (string) $nilaiOpsi)>{{ $teksOpsi }}</option>
                @endforeach
            </select>
        @elseif ($type === 'textarea')
            <textarea rows="3" {{ $kontrol->merge(['placeholder' => $placeholder])->class('py-2') }}>{{ $nilai }}</textarea>
        @else
            @if ($icon)
                <x-icon :name="$icon" class="pointer-events-none absolute top-2 left-2.5 text-muted" />
            @endif
            <input type="{{ $type }}" @unless ($type === 'password') value="{{ $nilai }}" @endunless {{ $kontrol->merge(['placeholder' => $placeholder])->class(['h-9', 'pl-9' => $icon]) }}>
        @endif
    </div>

    @if ($help)
        <p id="{{ $idBantu }}" class="mt-1 text-help text-muted">{{ $help }}</p>
    @endif

    @if ($pesanError)
        <p id="{{ $idError }}" class="mt-1 text-help text-danger">{{ $pesanError }}</p>
    @endif
</div>
