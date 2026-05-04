@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    <header class="proyecto-page-head">
        <div>
            <h2>Fondo bibliográfico</h2>
            <p class="proyecto-muted">Administración interna — consultas y filtros por título, autoría o editorial.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('libros.create') }}">Nuevo libro</a>
    </header>

    <form class="proyecto-search proyecto-card" method="get" action="{{ route('libros.index') }}">
        <label class="sr-only" for="q">Buscar</label>
        <input id="q" name="q" type="search" placeholder="Filtrar por título, autor o editorial…"
               value="{{ $busqueda }}">
        <button type="submit" class="btn btn-secondary">Buscar</button>
        @if ($busqueda !== '')
            <a class="btn btn-ghost" href="{{ route('libros.index') }}">Limpiar</a>
        @endif
    </form>

    @if ($libros->count() === 0)
        <article class="proyecto-card proyecto-empty">
            <h3>@if ($busqueda !== '')Sin coincidencias@else Todavía no hay libros @endif</h3>
            <p>
                @if ($busqueda !== '')
                    Prueba otro filtro o <a href="{{ route('libros.index') }}">muestra el catálogo completo</a>.
                @else
                    Comienza con el <a href="{{ route('libros.create') }}">registro de un ejemplar</a>.
                @endif
            </p>
        </article>
    @else
        <div class="proyecto-table-wrap proyecto-card tabla-libros">
            <table class="tabla-catalogo">
                <thead>
                    <tr>
                        <th scope="col" class="col-portada">Portada</th>
                        <th scope="col">Título</th>
                        <th scope="col">Autoría</th>
                        <th scope="col">Editorial</th>
                        <th scope="col">Año</th>
                        <th scope="col" class="num">Ej.</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($libros as $libro)
                        <tr>
                            <td class="col-portada">
                                @if ($libro->portada_url)
                                    <a href="{{ route('libros.show', $libro) }}" class="portada-mini-link">
                                        <img class="tabla-mini-portada" src="{{ $libro->portada_url }}"
                                             alt="" width="40" height="60" loading="lazy">
                                        <span class="sr-only">{{ $libro->titulo }}</span>
                                    </a>
                                @else
                                    <span class="portada-mini-vacia" aria-hidden="true"></span>
                                @endif
                            </td>
                            <td>
                                <a class="titulo-tabla"
                                   href="{{ route('libros.show', $libro) }}">{{ $libro->titulo }}</a>
                                @if ($libro->isbn)
                                    <span class="isbn-mini">{{ $libro->isbn }}</span>
                                @endif
                            </td>
                            <td>{{ $libro->autor }}</td>
                            <td>{{ $libro->editorial ?: '—' }}</td>
                            <td>{{ $libro->anio_publicacion ?? '—' }}</td>
                            <td class="num">{{ $libro->ejemplares }}</td>
                            <td class="tabla-acciones">
                                <a href="{{ route('libros.edit', $libro) }}">Editar</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <nav class="proyecto-pagination" aria-label="Paginación del catálogo">
            {{ $libros->links() }}
        </nav>
    @endif
@endsection
