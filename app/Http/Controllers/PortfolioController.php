<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::latest()->get();
        return view('portfolio.index', compact('portfolios'));
    }

    public function create()
    {
        return view('portfolio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'video_file'  => 'nullable|mimes:mp4,mov,avi|max:20480',
            'link'        => 'nullable|url',
        ]);

        $data = $request->only(['title','description','link']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('portfolio_images', 'public');
        }

        if ($request->hasFile('video_file')) {
            $data['video_file'] = $request->file('video_file')->store('portfolio_videos', 'public');
        }

        Portfolio::create($data);

        return redirect()->route('portfolio.index')->with('success', 'Portfolio created successfully.');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'video_file'  => 'nullable|mimes:mp4,mov,avi|max:20480',
            'link'        => 'nullable|url',
        ]);

        $data = $request->only(['title','description','link']);

        if ($request->hasFile('image')) {
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $data['image'] = $request->file('image')->store('portfolio_images', 'public');
        }

        if ($request->hasFile('video_file')) {
            if ($portfolio->video_file) {
                Storage::disk('public')->delete($portfolio->video_file);
            }
            $data['video_file'] = $request->file('video_file')->store('portfolio_videos', 'public');
        }

        $portfolio->update($data);

        return redirect()->route('portfolio.index')->with('success', 'Portfolio updated successfully.');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }
        if ($portfolio->video_file) {
            Storage::disk('public')->delete($portfolio->video_file);
        }
        $portfolio->delete();

        return redirect()->route('portfolio.index')->with('success', 'Portfolio deleted successfully.');
    }
}
