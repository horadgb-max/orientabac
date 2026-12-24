<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrientationController extends Controller
{
    public function metiersAvenir()
    {
        $user = Auth::user();

        $metiers = DB::table('metiers_avenir')->get();

        return view('metiers', compact('user', 'metiers'));
    }
}
