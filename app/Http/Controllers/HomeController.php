<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $index = Post::orderBy('created_at', 'desc')->take(3)->get(); 
        
        return view('layouts.site', compact('index'));
    }
}
