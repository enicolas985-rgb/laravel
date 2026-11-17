<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zonas extends Model
{
    protected $table="zonas";
        protected $primarykey="cod_zona";
        protected $fillable=['cod_zona','nom_zona'];
}
