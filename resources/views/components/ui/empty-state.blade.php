@props(['icon' => 'folder', 'title', 'description' => null])

<div {{ $attributes->class('flex flex-col items-center px-5 py-10 text-center sm:py-12') }}>
    <span class="ui-icon-box size-12"><x-ui.icon :name="$icon" class="size-6" /></span>
    <p class="mt-3 text-base font-semibold text-ink">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm leading-relaxed text-muted">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
