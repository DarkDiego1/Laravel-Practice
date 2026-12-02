<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
        $posts = Post::all();
        return view('Posts.index' , compact('posts'));
    }

    public function store(Request $request){
    
        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->content;
        $post->category = "Categoria de prueba 3";

        $post->save();

        return redirect()->route('posts.index');
    }

    public function create() {
        return view('Posts.create');
}

    public function edit($post) {
        $post = Post::find($post);
        return view('Posts.edit', compact('post'));
    }

    public function show($post){
        $post = Post::find($post);
        return view('Posts.show', compact('post'));
    }
}

