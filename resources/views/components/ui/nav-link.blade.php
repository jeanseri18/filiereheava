@props(['routeName', 'icon', 'match' => null])

@php($active = request()->routeIs($match ?? $routeName))

<a href="{{ route($routeName) }}" @if ($active) aria-current="page" @endif
    @class([
        'group flex min-h-9 items-center gap-2.5 rounded-lg border border-transparent px-2.5 py-2 text-[0.8125rem] leading-tight font-medium text-white transition',
        'border-white/50 bg-brand-700 font-semibold' => $active,
        'hover:bg-brand-700' => ! $active,
    ])>
    <x-ui.icon :name="$icon" class="size-4 opacity-80 group-hover:opacity-100" />
    {{ $slot }}
</a>
