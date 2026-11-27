@extends('layouts.app')
@section('title', 'Courrier')

@section('content')
    <div class="ui-form-page">
        <x-ui.page-heading :title="$courrier->title" :back-href="route('courriers.index')" back-label="Courriers" />
        <article class="ui-card">
            <header class="ui-section-head flex items-center gap-3">
                <span class="ui-icon-box"><x-ui.icon name="mail" /></span>
                <div>
                    <h2 class="text-base">Contenu du courrier</h2>
                    <p class="mt-1 text-sm font-normal text-muted">{{ $courrier->type }}</p>
                </div>
            </header>
            <div class="ui-pane">
                <p class="wrap-break-word whitespace-pre-wrap text-sm leading-relaxed">{{ $courrier->content }}</p>
                @if ($courrier->attachment)
                    <div class="border-t border-line pt-4">
                        <a href="{{ asset('storage/' . $courrier->attachment) }}" class="ui-button ui-button-secondary" download>
                            <x-ui.icon name="download" class="size-4" /> Télécharger la pièce jointe
                        </a>
                    </div>
                @endif
            </div>
        </article>
    </div>
@endsection
