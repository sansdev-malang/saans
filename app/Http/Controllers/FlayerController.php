<?php

namespace App\Http\Controllers;

use App\Models\Flayer;
use Illuminate\Contracts\View\View;

class FlayerController extends Controller
{
    /**
     * Show the latest published flayer tabloid and list of editions.
     */
    public function index(): View
    {
        $flayers = Flayer::published()
            ->latest('published_at')
            ->latest()
            ->get();

        $activeFlayer = $flayers->first();

        return view('flayers.show', compact('flayers', 'activeFlayer'));
    }

    /**
     * Show a specific published flayer tabloid by slug.
     */
    public function show(string $slug): View
    {
        $flayers = Flayer::published()
            ->latest('published_at')
            ->latest()
            ->get();

        $activeFlayer = $flayers->firstWhere('slug', $slug)
            ?? Flayer::published()->where('slug', $slug)->firstOrFail();

        return view('flayers.show', compact('flayers', 'activeFlayer'));
    }
}
