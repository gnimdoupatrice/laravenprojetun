<?php

namespace App\Http\Controllers;

use App\Models\Categorie;

class welcomecontroller extends Controller
{
    //

    public function index()
    {
        $categories = Categorie::all();

        return view('welcome', compact('categories'));
    }
}