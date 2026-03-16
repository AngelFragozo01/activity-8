@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm mt-4">
            <img src="{{ $superhero->photo_url }}" class="card-img-top" alt="{{ $superhero->superhero_name }}" style="max-height: 400px; object-fit: cover;">
            <div class="card-body text-center">
                <h3 class="card-title">{{ $superhero->superhero_name }}</h3>
                <h5 class="text-muted">Identidad Real: {{ $superhero->real_name }}</h5>
                <p class="card-text mt-3">{{ $superhero->additional_info }}</p>
                
                <a href="{{ route('superheroes.index') }}" class="btn btn-primary mt-3">Volver al inicio</a>
            </div>
        </div>
    </div>
</div>
@endsection