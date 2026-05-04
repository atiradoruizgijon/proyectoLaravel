@extends('layouts.app')

@section('title', $libro->titulo)

@section('content')
    <article class="proyecto-card ficha-libro">
        <header class="ficha-head ficha-head-con-portada">
            @if ($libro->portada_url)
                <div class="ficha-portada-wrap">
                    <img class="libro-portada-principal" src="{{ $libro->portada_url }}"
                         alt="Portada de {{ $libro->titulo }}" width="220" height="330" loading="lazy">
                </div>
            @endif
            <div class="ficha-texto-acciones">
                <div>
                    <p class="proyecto-eyebrow">Ficha técnica</p>
                    <h2>{{ $libro->titulo }}</h2>
                    <p class="autor-display">{{ $libro->autor }}</p>
                </div>
                <div class="ficha-acciones">
                    <a class="btn btn-secondary" href="{{ route('libros.edit', $libro) }}">Corregir datos</a>
                    <form action="{{ route('libros.destroy', $libro) }}" method="post"
                          class="inline-form"
                          onsubmit="return confirm('¿Dar de baja este título del catálogo de forma irreversible?');">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger">Eliminar del catálogo</button>
                    </form>
                </div>
            </div>
        </header>

        <dl class="detalle-catalogo">
            <div><dt>Editorial</dt><dd>{{ $libro->editorial ?: 'Sin consignar' }}</dd></div>
            <div><dt>Año</dt><dd>{{ $libro->anio_publicacion ?? '—' }}</dd></div>
            <div><dt>ISBN</dt><dd>{{ $libro->isbn ?? 'Sin consignar' }}</dd></div>
            <div><dt>Ejemplares físicos</dt><dd>{{ $libro->ejemplares }}</dd></div>
            <div><dt>Alta del registro</dt><dd>{{ $libro->created_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</dd></div>
            <div><dt>Última revisión</dt><dd>{{ $libro->updated_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</dd></div>
        </dl>

        <p class="detalle-final">
            <a href="{{ route('libros.index') }}">« Volver al listado general</a>
        </p>
    </article>
@endsection
