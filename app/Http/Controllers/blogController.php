<?php

namespace App\Http\Controllers;

use App\Models\BlogVideo;
use Illuminate\Http\Request;

class BlogVideoController extends Controller
{
    public function index()
    {
        $videos = BlogVideo::latest()->get();
        return view('blog_videos.index', compact('videos'));
    }

    public function create()
    {
        return view('blog_videos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
            'description' => 'nullable|string',
        ]);

        BlogVideo::create($request->all());

        return redirect()->route('blog.videos')->with('success', 'Video added successfully.');
    }
}
