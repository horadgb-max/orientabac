<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('accueil');
    }

    // Nouvelle méthode pour la page En savoir plus
    public function apropos()
    {
        return view('apropos');
    }

}
