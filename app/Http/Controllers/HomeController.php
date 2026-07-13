<?php

namespace App\Http\Controllers;

use App\Models\Trainer;

class HomeController extends Controller
{
    public function index()
    {
        $trainers = Trainer::orderBy('id')->get();

        return view('home.index', compact('trainers'));
    }
}
