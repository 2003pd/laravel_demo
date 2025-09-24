<?php

// app/Http/Controllers/FileController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;

class FileController extends Controller
{
    // Show upload form
    public function create()
    {
        return view('files.create');
    }

    // Handle file upload
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->storeAs('uploads', $fileName, 'public');

            // Save info in database
            File::create([
                'name' => $fileName,
                'path' => '/storage/'.$filePath
            ]);

            return back()->with('success','File uploaded successfully.');
        }

        return back()->with('error','File upload failed.');
    }

    // Display all files
    public function index()
    {
        $files = File::all();
        return view('files.index', compact('files'));
    }
}

