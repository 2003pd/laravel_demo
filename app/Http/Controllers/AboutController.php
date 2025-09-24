<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{public function index()
    {
        // Array of images (can be from storage or public folder)
        $slides = [
            ['image' => 'images/aboutslide1.jpg', 'alt' => 'Slide 1'],
            ['image' => 'images/aboutslide2.jpg', 'alt' => 'Slide 2'],
            ['image' => 'images/aboutslide3.jpg', 'alt' => 'Slide 3'],
        ];

        return view('about/aboutpage', compact('slides'));
    }
}

    //

