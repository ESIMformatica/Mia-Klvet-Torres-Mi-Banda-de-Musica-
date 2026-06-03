<?php

namespace App\Http\Controllers;

class GrupoController extends Controller
{
    public function index()
    {
        $grupo = "Grupo Coldplay";
        $tema = "Banda de música";
        $integrantes = [
            "Chris Martin",
            "Jonny Buckland",
            "Guy Berryman",
            "Will Champion"
        ];

        $cancion = "Fix You";

        return view('grupo', compact('grupo','tema','integrantes','cancion'));
    }

    public function curiosidad()
    {
        return view('curiosidad');
    }
}
