<?php

namespace App\Http\Controllers;

use App\Models\Alat;

class PublicController extends Controller
{
    public function index()
    {
        $alats = Alat::latest()->get();

        return view('public.index', compact('alats'));
    }
}