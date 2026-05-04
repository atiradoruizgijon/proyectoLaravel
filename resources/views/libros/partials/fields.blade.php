{{-- Vista parcial compartida por alta y edición. $libro es null en el alta. --}}
<div class="form-grid">
    <div class="form-field form-field-span">
        <label for="portada">Portada (JPEG, PNG, WebP… · máx. 3&nbsp;MB)</label>
        <input id="portada" name="portada" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
        @error('portada')
            <span class="form-error">{{ $message }}</span>
        @enderror
        @isset($libro)
            @if ($libro->portada_url)
                <figure class="portada-previa-editar">
                    <img src="{{ $libro->portada_url }}" alt="Portada actual de {{ $libro->titulo }}" width="160" height="240" loading="lazy">
                </figure>
            @endif
        @endisset
        <p class="form-help">Opcional: se guarda como archivo público enlazado a la ficha del libro.</p>
    </div>

    <div class="form-field form-field-span">
        <label for="titulo">Título</label>
        <input id="titulo" name="titulo" type="text" required maxlength="255"
               value="{{ old('titulo', $libro?->titulo) }}">
        @error('titulo')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="autor">Autoría</label>
        <input id="autor" name="autor" type="text" required maxlength="160"
               value="{{ old('autor', $libro?->autor) }}">
        @error('autor')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="editorial">Editorial</label>
        <input id="editorial" name="editorial" type="text" maxlength="160"
               value="{{ old('editorial', $libro?->editorial) }}">
        @error('editorial')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="anio_publicacion">Año de publicación</label>
        <input id="anio_publicacion" name="anio_publicacion" type="number" inputmode="numeric" min="1000" max="2100"
               value="{{ old('anio_publicacion', $libro?->anio_publicacion) }}">
        @error('anio_publicacion')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="isbn">ISBN</label>
        <input id="isbn" name="isbn" type="text" maxlength="32" placeholder="Ej. 978-84…"
               value="{{ old('isbn', $libro?->isbn) }}">
        @error('isbn')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="ejemplares">Ejemplares</label>
        <input id="ejemplares" name="ejemplares" type="number" min="1" max="255" required
               value="{{ old('ejemplares', $libro?->ejemplares ?? 1) }}">
        @error('ejemplares')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>
