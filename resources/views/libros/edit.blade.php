@extends('layouts.app')

@section('title', 'Editar libro')

@section('content')
    <article class="proyecto-card form-card-wide">
        <header class="proyecto-form-head">
            <h2>Actualizar ficha</h2>
            <p class="proyecto-muted">{{ $libro->titulo }}</p>
        </header>

        <form action="{{ route('libros.update', $libro) }}" method="post" enctype="multipart/form-data" novalidate>
            @csrf
            @method('put')
            @include('libros.partials.fields', ['libro' => $libro])

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Actualizar registros</button>
                <a class="btn btn-ghost" href="{{ route('libros.show', $libro) }}">Volver a la ficha</a>
            </div>
        </form>
    </article>
@endsection
