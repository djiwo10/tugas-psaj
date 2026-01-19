<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index() {
        return 'Materi Index';
    }

    public function show($materi) {
        return 'Materi Detail';
    }
}
