@props(['status'])

@php($archived = $status === \App\Models\Document::STATUS_ARCHIVED)

<span class="ui-badge {{ $archived ? 'ui-badge-neutral' : 'ui-badge-success' }}">{{ $archived ? 'Archivé' : 'Disponible' }}</span>
