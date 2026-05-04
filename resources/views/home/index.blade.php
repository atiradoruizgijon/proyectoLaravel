@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <article class="proyecto-card proyecto-hero">
        <p class="proyecto-eyebrow">Biblioteca institucional</p>
        <h2>Gestiona el fondo bibliográfico</h2>
        <p class="proyecto-lead">
            Consulta los volúmenes disponibles y mantén inventario de cada título: altas,
            modificaciones y bajas cuando un ejemplar deje de estar en sala o depósito.
        </p>

        <div class="proyecto-stats">
            <div class="proyecto-stat">
                <span class="proyecto-stat-value">{{ number_format($titulosRegistrados) }}</span>
                <span class="proyecto-stat-label">títulos en catálogo</span>
            </div>
            <div class="proyecto-stat">
                <span class="proyecto-stat-value">{{ number_format($ejemplaresTotales) }}</span>
                <span class="proyecto-stat-label">ejemplares contabilizados</span>
            </div>
        </div>

        <p class="proyecto-actions">
            <a class="btn btn-primary" href="{{ route('libros.index') }}">Abrir catálogo</a>
            <a class="btn btn-secondary" href="{{ route('libros.create') }}">Registrar libro</a>
        </p>
    </article>
@endsection
