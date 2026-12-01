<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categoria';
    protected $primaryKey = 'codigo';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nom_categoria',
    ];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_codigo', 'codigo');
    }
}
