@props(['employee', 'photo' => null])

<div class="flex min-w-0 flex-wrap items-center gap-4 sm:flex-nowrap sm:gap-6">
    <div class="relative size-24 shrink-0 overflow-hidden rounded-full border-2 border-white/50 bg-brand-700 sm:size-28">
        <x-ui.avatar :name="$employee->nom" :src="$photo ?? $employee->profilePhotoUrl()" class="size-full rounded-none text-3xl" />
        {{ $preview ?? '' }}
    </div>
    <div class="min-w-0">
        <div class="flex flex-wrap items-baseline gap-x-3 gap-y-2">
            <h2 id="employee-name" class="wrap-break-word text-2xl font-semibold text-white sm:text-3xl">{{ $employee->nom }}</h2>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/40 px-2.5 py-1 text-xs font-semibold text-white">
                <span class="size-1.5 rounded-full {{ $employee->status === 'actif' ? 'bg-brand-200' : 'bg-white/50' }}" aria-hidden="true"></span>
                {{ $employee->status === 'actif' ? 'Actif' : 'Inactif' }}
            </span>
        </div>
        <p class="mt-1.5 wrap-break-word text-sm text-white sm:text-base">{{ $employee->email }}</p>
    </div>
</div>
