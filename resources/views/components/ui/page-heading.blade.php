@props(['title', 'description' => null, 'backHref' => null, 'backLabel' => 'Retour'])

<header {{ $attributes->class('space-y-3') }}>
    @if ($backHref)
        <a href="{{ $backHref }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-800 hover:underline">
            <x-ui.icon name="arrow-left" class="size-4" /> {{ $backLabel }}
        </a>
    @endif
    <div class="ui-heading">
        <div>
            <h1>{{ $title }}</h1>
            @if ($description)
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">{{ $description }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</header>
