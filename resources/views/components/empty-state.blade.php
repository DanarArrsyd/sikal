@props(['title'])

<div {{ $attributes->class('rounded-lg border border-line bg-surface px-6 py-12 text-center') }}>
    <p class="text-body font-medium text-ink">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <p class="mx-auto mt-1 max-w-md text-body text-muted">{{ $slot }}</p>
    @endif
    @isset($action)
        <div class="mt-6 flex justify-center gap-4">{{ $action }}</div>
    @endisset
</div>
