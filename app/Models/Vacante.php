<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacante extends Model
{
    protected $fillable = [
        'user_id',
        'folio',
        'nombre_empresa',
        'puesto_empresa',
        'cv_adjunto',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}