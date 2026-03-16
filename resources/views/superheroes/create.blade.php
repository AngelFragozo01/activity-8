@extends('layouts.app')

@section('content')
<h2>Registrar Superhéroe</h2>

<div class="card shadow-sm mt-3">
    <div class="card-body">
        <form action="{{ route('superheroes.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nombre Real</label>
                <input type="text" name="real_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nombre de Superhéroe</label>
                <input type="text" name="superhero_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">URL de la Foto</label>
                <input type="url" name="photo_url" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Información Adicional</label>
                <textarea name="additional_info" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection