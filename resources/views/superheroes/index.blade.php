@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Lista de Superhéroes</h2>
    <a href="{{ route('superheroes.create') }}" class="btn btn-success">Registrar Nuevo</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de Superhéroe</th>
                    <th>Nombre Real</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($superheroes as $hero)
                <tr>
                    <td>{{ $hero->id }}</td>
                    <td><strong>{{ $hero->superhero_name }}</strong></td>
                    <td>{{ $hero->real_name }}</td>
                    <td>
                        <a href="{{ route('superheroes.show', $hero->id) }}" class="btn btn-info btn-sm text-white">Ver</a>
                        <a href="{{ route('superheroes.edit', $hero->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminarlo?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection