<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubseccionElemento extends Model
{
     protected $table = 'subseccion_elementos';
    public $timestamps = false;

    protected $fillable = [
        'subseccion_id', 'tipo', 'contenido', 'url', 'alt', 'orden'
    ];

    public function subseccion()
    {
        return $this->belongsTo(ArticuloSubseccion::class, 'subseccion_id');
    }
}
