<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Category;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function blog()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(6);
        $categories = Category::all();
        $recentPosts = Post::orderBy('created_at', 'desc')->take(5)->get();

        return view('blog.blog', compact('posts', 'categories', 'recentPosts'));
    }

    public function search(Request $request)
    {
        $query = $request->get('search');
        $posts = Post::where('title', 'LIKE', '%' . $query . '%')
                     ->orWhere('body', 'LIKE', '%' . $query . '%')
                     ->orderBy('created_at', 'desc')
                     ->paginate(6);
    
        $categories = Category::all();
        $recentPosts = Post::orderBy('created_at', 'desc')->take(5)->get();
    
        return $posts->isEmpty()
            ? view('blog.blog', compact('categories', 'recentPosts', 'query'))->with('error', 'No results found.')
            : view('blog.blog', compact('posts', 'categories', 'recentPosts', 'query'));
    }

    public function postDetail(Request $request)
    {
        $post = Post::whereSlug($request->slug)->firstOrFail();
        $recentPosts = Post::orderBy('created_at', 'desc')->take(5)->get();
        return view('blog.post-detail', compact('post', 'recentPosts'));
    }
}
