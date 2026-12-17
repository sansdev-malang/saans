<?php

namespace App\Http\Controllers;

use App\Support\ComingSoon;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        if (ComingSoon::isActive()) {
            return view('coming-soon', [
                'comingSoon' => ComingSoon::settings(),
                'site' => config('glowtide.site', []),
                'isPreview' => false,
            ]);
        }

        return view('home');
    }

    /**
     * Permanently render the coming soon / info hub page regardless of toggle state.
     */
    public function comingSoon(): View
    {
        return view('coming-soon', [
            'comingSoon' => ComingSoon::settings(),
            'site' => config('glowtide.site', []),
            'isPreview' => false,
        ]);
    }
}
