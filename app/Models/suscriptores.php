<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class suscriptores extends Model
{
      use HasFactory;

    protected $table = 'suscriptores';

    protected $primaryKey = 'ID';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $guarded = ['ID'];
}
