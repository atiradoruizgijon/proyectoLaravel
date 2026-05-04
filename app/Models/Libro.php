<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $fillable = [
        'titulo',
        'autor',
        'editorial',
        'anio_publicacion',
        'isbn',
        'ejemplares',
        'portada_path',
    ];

    protected function casts(): array
    {
        return [
            'anio_publicacion' => 'integer',
            'ejemplares' => 'integer',
        ];
    }

    public function getPortadaUrlAttribute(): ?string
    {
        return $this->portada_path
            ? asset('storage/'.$this->portada_path)
            : null;
    }
}
