@extends('layouts.appprint')

@section('title', 'Attestation de Stage')

@section('content')
<h1 style="margin-top:0; margin-bottom:10pt; line-height:115%; font-size:12pt;">
    <span style="font-family:'Arial Narrow';">N° CNPS EMPLOYEUR : 374353</span>
</h1>

<div class="text-center mb-4" style="margin-top: 30px;">
    <h3><strong><u>ATTESTATION DE STAGE </u></strong></h3>
</div>

<div style="text-align: justify; font-size: 12pt;">
    <p>
        Je soussigné <strong>GBAHI Djoua Luc</strong>, Directeur Exécutif de la Fédération des OPA de Producteurs
        de la Filière Hévéa de Côte d'Ivoire (FPH-CI), certifie que
        <strong>M./Mlle {{ $attestation->user?->nom ?? 'Utilisateur indisponible' }}</strong>, a effectué un stage de
        <strong>{{ $attestation->duree_stage }}</strong> mois au sein de ma structure.
    </p>

    <p>
        Ledit stage s'est déroulé au bureau FPH-CI du secteur hévéicole de
        <strong>{{ $attestation->secteur }}</strong>, du <strong>{{ \Carbon\Carbon::parse($attestation->date_debut)->locale('fr')->isoFormat('D MMMM YYYY') }}</strong>
        au <strong>{{ \Carbon\Carbon::parse($attestation->date_fin)->locale('fr')->isoFormat('D MMMM YYYY') }}</strong>.
    </p>

    <p>
        En foi de quoi, je lui délivre la présente attestation pour servir et valoir ce que de droit.
    </p>
</div>

<div style="margin-top: 80px;">
    <p class="text-end">
        Fait à Abidjan, le <strong>{{ now()->locale('fr')->isoFormat('D MMMM YYYY') }}</strong>
    </p>
    <p class="text-end" style="margin-top: 10px;">
        <strong>Le Directeur Exécutif</strong>
    </p>
    
    <p class="text-end" style="margin-top: 40px;">
        <strong>GBAHI Djoua Luc</strong>
    </p>
    
    {{-- <p class="text-end" style="color:green; margin-top: 5px;">
        <strong>{{ $attestation->validation_directeur ? 'Validée' : 'Non Validée' }}</strong>
    </p> --}}
</div>
@endsection