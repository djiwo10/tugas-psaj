<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MateriController extends Controller
{
    /*
    |----------------------------------
    | PUBLIC LANDING (BELUM LOGIN)
    |----------------------------------
    */
    public function landingMatematika()
    {
        return view('landing'); // landing.blade.php
    }

    public function landingPpkn()
    {
        return view('ppkn'); // ppkn.blade.php
    }

    /*
    |----------------------------------
    | AUTHENTICATED USER
    |----------------------------------
    */
    public function index()
    {
        return 'Materi Index';
    }

    public function show($materi)
    {
        return 'Materi Detail';
    }
}
