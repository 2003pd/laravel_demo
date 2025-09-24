<?php

namespace App\Http\Controllers;

use App\Models\BlogVideo;
use Illuminate\Http\Request;

class BlogVideoController extends Controller
{
    // Display all videos
    public function index()
    {
        $videos = BlogVideo::latest()->get();
        return view('blog_videos.index', compact('videos'));
    }

    // Show upload form
    public function create()
    {
        return view('blog_videos.create');
    }

    // Handle video upload
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|mimes:mp4,mov,avi,wmv|max:20000', // max 20MB
            'description' => 'nullable|string',
        ]);

        // Upload video to public/uploads/videos
        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = time() . '_' . $video->getClientOriginalName();
            $video->move(public_path('uploads/videos'), $videoName);

            // Save video info in database
            BlogVideo::create([
                'title' => $request->title,
                'video_url' => 'uploads/videos/' . $videoName,
                'description' => $request->description,
            ]);
        }

        return redirect()->route('blog.videos')->with('success', 'Video uploaded successfully.');
    }
}
