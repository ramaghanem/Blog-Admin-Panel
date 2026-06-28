<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function home()
{
    $posts = Post::with('categories')->get();

    return view('home', compact('posts'));
}

public function category($id)
{
    $category = Category::with('posts')->findOrFail($id);

    return view('category', compact('category'));
}


public function show($id)
{
    $post = Post::with('categories')->findOrFail($id);

    return view('single-post', compact('post'));
}
}
