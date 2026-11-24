<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticuloSubseccion extends Model
{
    protected $table = 'articulo_subsecciones';
    public $timestamps = false;

    protected $fillable = [
        'articulo_id', 'titulo', 'orden'
    ];

    public function elementos()
    {
        return $this->hasMany(SubseccionElemento::class, 'subseccion_id')
            ->orderBy('orden', 'asc');
    }
}
