@props(['id', 'title', 'confirm', 'action', 'method' => 'POST', 'variant' => 'primary'])

{{-- Dialog native: Esc menutup tanpa JS tambahan, autofocus menaruh fokus awal di Batal. --}}
<dialog
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-judul"
    {{ $attributes->class('m-auto w-full max-w-md rounded-lg text-left whitespace-normal border border-line bg-surface p-6 text-ink shadow-dialog') }}
>
    <h2 id="{{ $id }}-judul" class="text-h2 font-semibold">{{ $title }}</h2>
    <div class="mt-2 text-body text-muted">{{ $slot }}</div>

    <div class="mt-6 flex items-center justify-end gap-4">
        <form method="dialog">
            <x-button variant="link" autofocus>Batal</x-button>
        </form>
        <form method="POST" action="{{ $action }}">
            @csrf
            @if (strtoupper($method) !== 'POST')
                @method($method)
            @endif
            <x-button :variant="$variant">{{ $confirm }}</x-button>
        </form>
    </div>
</dialog>
