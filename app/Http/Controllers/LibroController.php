<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LibroController extends Controller
{
    /**
     * vista para listar los libros
     */
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('q', ''));

        $query = Libro::query();

        // busqueda en la base de datos segun titulo, autor o editorial
        if ($busqueda !== '') {
            $patron = '%'.$busqueda.'%';
            $query->where(function ($q) use ($patron) {
                $q->where('titulo', 'like', $patron)
                    ->orWhere('autor', 'like', $patron)
                    ->orWhere('editorial', 'like', $patron);
            });
        }

        // paginacion
        $libros = $query->orderBy('titulo')->paginate(15)->withQueryString();

        return view('libros.index', [
            'libros' => $libros,
            'busqueda' => $busqueda,
        ]);
    }

    /**
     * vista para crear un libro
     */
    public function create(): View
    {
        return view('libros.create');
    }

    /**
     * endpoint para crear un libro
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarCamposLibro($request);

        // si se ha subido una portada, se guarda en el sistema de archivos
        if ($request->hasFile('portada')) {
            $datos['portada_path'] = $request->file('portada')->store('portadas', 'public');
        }

        Libro::query()->create($datos);

        return redirect()->route('libros.index')
            ->with('ok', 'Libro registrado correctamente.');
    }

    /**
     * vista para mostrar un libro
     */
    public function show(Libro $libro): View
    {
        return view('libros.show', compact('libro'));
    }

    /**
     * vista paraeditar un libro
     */
    public function edit(Libro $libro): View
    {
        return view('libros.edit', compact('libro'));
    }

    /**
     * endpoint para actualizar un libro
     */
    public function update(Request $request, Libro $libro): RedirectResponse
    {
        $datos = $this->validarCamposLibro($request, $libro);

        if ($request->hasFile('portada')) {
            $this->borrarPortada($libro->portada_path);

            // guardar la nueva portada en el sistema de archivos
            $datos['portada_path'] = $request->file('portada')->store('portadas', 'public');
        }

        $libro->update($datos);

        return redirect()->route('libros.show', $libro)
            ->with('ok', 'Cambios guardados.');
    }

    /**
     * eliminar un libro
     */
    public function destroy(Libro $libro): RedirectResponse
    {
        $titulo = $libro->titulo;
        $this->borrarPortada($libro->portada_path);
        $libro->delete();

        return redirect()->route('libros.index')
            ->with('ok', '«'.$titulo.'» ha sido eliminado del catálogo.');
    }

    /**
     * validar los campos del formulario
     */
    protected function validarCamposLibro(Request $request, ?Libro $libroActual = null): array
    {
        // para usar el metodo de validación se le pasa un array asociativo,
        // siendo las claves los campos de la tabla en la bd
        // y los valores las propiedades de los campos
        $datos = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:160',
            'editorial' => 'nullable|string|max:160',
            'anio_publicacion' => 'nullable|integer|min:1000|max:2100',
            'isbn' => ['nullable', 'string', 'max:32', Rule::unique('libros', 'isbn')->ignore($libroActual)],
            'ejemplares' => 'required|integer|min:1|max:255',
            'portada' => 'nullable|image|max:3072',
        ]);

        // se elimina el campo portada del array asociativo para no guardarlo en la bd
        unset($datos['portada']);

        return $datos;
    }

    /**
     * borrar la portada del sistema de archivos
     */
    protected function borrarPortada(?string $rutaRelativa): void
    {
        if (! $rutaRelativa || ! Storage::disk('public')->exists($rutaRelativa)) {
            return;
        }

        Storage::disk('public')->delete($rutaRelativa);
    }
}
