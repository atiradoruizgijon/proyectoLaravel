@extends('layouts.app')

@section('title', 'Registrar libro')

@section('content')
    <article class="proyecto-card form-card-wide">
        <header class="proyecto-form-head">
            <h2>Ficha bibliográfica</h2>
            <p class="proyecto-muted">Introduce los metadatos del volumen físico antes de ubicarlo.</p>
        </header>

        <form action="{{ route('libros.store') }}" method="post" enctype="multipart/form-data" novalidate>
            @csrf
            @include('libros.partials.fields', ['libro' => null])

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar en catálogo</button>
                <a class="btn btn-ghost" href="{{ route('libros.index') }}">Cancelar</a>
            </div>
        </form>
    </article>
@endsection
