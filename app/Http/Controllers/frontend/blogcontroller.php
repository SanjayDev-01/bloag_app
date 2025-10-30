<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class blogcontroller extends Controller
{
    public function index(){
        $blogs = Post::paginate(1);
        return view('frontend.blog', compact('blogs'));
    }
}
