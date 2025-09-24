<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
         $cards = [
        [
            'title' => 'Web Development',
            'description' => 'Build modern and responsive websites with Laravel + React.',
            'image' => 'images/webcard.jpg',
        ],
        [
            'title' => 'Mobile Apps',
            'description' => 'Create cross-platform mobile apps with Flutter & React Native.',
            'image' => 'images/mobilecard.jpg',
        ],
        [
            'title' => 'AI & ML',
            'description' => 'Work with AI models and machine learning for smart solutions.',
            'image' => 'images/aiml.jpg',
        ],
         [
            'title' => 'salesforce',
            'description' => 'Work with Salesforce for CRM solutions and integrations.',
            'image' => 'images/sales.png',
        ],
         [
            'title' => 'graphic design',
            'description' => 'Work with graphic design tools and techniques.',
            'image' => 'images/graphic.jpg',
        ],
         [
            'title' => 'data science',
            'description' => 'Work with data science tools and techniques.',
            'image' => 'images/data science.jpg',
        ],
    ];



        $heroText = "How can we help you?";
        $subText = "Welcome to our website.";
         $Text= "Laravel is a powerful PHP framework for building web applications with elegant syntax and robust features.";
        return view('Homepage', compact('heroText', 'subText', 'cards', 'Text'));
    }
}
