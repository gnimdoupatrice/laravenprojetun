<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{



    public function create()
    {
        return view('categories.create');

        
    }

 public function index()
    {$Categories = Categorie::all();

        return view('categories.index', compact('Categories'));

        





    public function store(Request $request)
    {
       $inputs = $request->all();
        Categorie::create( ['libelle'=>$inputs[
        'libelle']]);
       return view('categories.create');
    }
}