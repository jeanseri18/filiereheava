@props(['name', 'src' => null])

<span {{ $attributes->class(['inline-grid shrink-0 place-items-center overflow-hidden rounded-full bg-brand-700 font-semibold text-white', 'size-10' => ! $attributes->has('class')]) }} aria-hidden="true">
    @if ($src)
        <img src="{{ $src }}" alt="" loading="lazy" class="size-full object-cover">
    @else
        {{ mb_strtoupper(mb_substr(trim($name ?? ''), 0, 1)) ?: 'U' }}
    @endif
</span>
