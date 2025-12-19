<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class Sastreria extends Model
{
    protected $table = 'sastrerias';

    protected $fillable = [
        'cedula',
        'cliente',
        'tipo',
        'arreglo',
        'telefono',
        'estado',
        'observaciones',
        'fechaEntrega'
    ];

    protected $casts = [
        'fechaEntrega' => 'datetime'
    ];

    static public function getSastrerias():Collection{
        return self::all();
    }

    static public function getSastreriaById($id){
        return self::find($id);
    }
}
