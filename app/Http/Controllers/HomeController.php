<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\CampusProfile;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profile = CampusProfile::first();
        $programs = StudyProgram::withCount(['practiceSites' => fn ($query) => $query->active()])
            ->orderBy('name')->get();
        $posts = Post::published()->with('user:id,name')
            ->latest('published_at')->take(3)->get();
        $announcements = Announcement::published()
            ->latest('published_at')->take(3)->get();
        $facilities = Facility::orderBy('name')->take(3)->get();

        return view('public.home', compact('profile', 'programs', 'posts', 'announcements', 'facilities'));
    }
}
