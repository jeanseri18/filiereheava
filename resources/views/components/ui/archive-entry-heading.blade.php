@props(['title', 'kind', 'icon', 'backHref', 'backLabel'])

<div class="space-y-4">
    <a href="{{ $backHref }}" class="inline-flex items-center gap-2 rounded-sm text-sm font-semibold text-brand-800 hover:underline">
        <x-ui.icon name="arrow-left" class="size-4" /> {{ $backLabel }}
    </a>
    <header class="flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-linear-to-br from-brand-900 to-brand-700 p-5 text-white sm:p-7">
        <div class="flex min-w-0 flex-1 items-start gap-4 sm:items-center">
            <span class="grid size-12 shrink-0 place-items-center rounded-xl border border-white/35 bg-white/10 sm:size-15">
                <x-ui.icon :name="$icon" class="size-6 sm:size-7" />
            </span>
            <div class="min-w-0">
                <p class="text-xs font-semibold text-white">{{ $kind }}</p>
                <h1 class="mt-1 wrap-break-word text-2xl text-white sm:text-3xl">{{ $title }}</h1>
                @isset($meta)
                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-white">{{ $meta }}</div>
                @endisset
            </div>
        </div>
        @isset($actions)
            <div class="flex w-full flex-wrap items-center gap-2 lg:w-auto">{{ $actions }}</div>
        @endisset
    </header>
</div>
