<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::published()->with('user:id,name')
            ->latest('published_at')->paginate(9)->withQueryString();

        return view('public.announcements.index', compact('announcements'));
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::published()->with('user:id,name')
            ->where('slug', $slug)->firstOrFail();

        return view('public.announcements.show', compact('announcement'));
    }
}
