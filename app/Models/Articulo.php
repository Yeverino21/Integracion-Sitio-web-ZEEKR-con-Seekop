<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
     protected $table = 'articulos';
    public $timestamps = false; // porque usas `creado_en` y `actualizado_en`

    protected $fillable = [
        'titulo', 'slug', 'resumen', 'imagen_principal',
        'categoria', 'status', 'fecha'
    ];

    public function subsecciones()
    {
        return $this->hasMany(ArticuloSubseccion::class, 'articulo_id')
            ->orderBy('orden', 'asc');
    }
}
