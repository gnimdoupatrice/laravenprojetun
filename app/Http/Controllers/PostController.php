<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    //

    public function create(){
        $categories = \App\Models\Categorie::all();
        return view('posts.create', compact('categories'));
    }






public function store(Request $request)
{


    $inputs = $request->all();
    $post=Post::create([
        'user_id' => 1,
        'baniere' => $inputs['baniere'],
        'titre' => $inputs['titre'],
        'contenue' => $inputs['contenue'],
        'date_publication' => $inputs['date_publication'],

    ]);

        
        $post->categories()->attach($inputs['categorie']);

         return to_route('home');
   
    }
    
    
}