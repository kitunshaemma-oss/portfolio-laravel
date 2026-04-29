@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <div class="hero-section">
        <h1 class="display-4 fw-bold">Emmanuel Kitunsa Kakunka</h1>
        <p class="lead">Étudiant en Informatique à l'UPL - Filière Intelligence Artificielle</p>
        <p>Apprenti développeur ambitieux</p>
        <hr>
        <a href="{{ route('about') }}" class="btn btn-light btn-lg me-2">En savoir plus</a>
        <a href="{{ route('projects') }}" class="btn btn-outline-light btn-lg">Voir mes projets</a>
    </div>
</div>
@endsection