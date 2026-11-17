<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Zonas;

class ZonasController extends Controller
{
    public function index(){
        //return 'index';
        $zonas = Zonas::all();
        return view('zonas.index',compact('zonas'));
    }
}
