<?php

namespace App\Http\Controllers;

use App\Models\Trainer;

class TrainerController extends Controller
{
    public function index()
    {
        $trainers = Trainer::orderBy('id')->get();

        return view('trainers.index', compact('trainers'));
    }
}
