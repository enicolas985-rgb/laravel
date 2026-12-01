<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'codigo';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'descripcion',
        'unidad_medida',
        'precio',
        'categoria_codigo',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_codigo', 'codigo');
    }
}
