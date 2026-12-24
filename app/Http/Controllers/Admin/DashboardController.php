<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\PracticeSite;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'Berita' => Post::count(),
            'Pengumuman' => Announcement::count(),
        ];

        if (auth()->user()->isAdmin()) {
            $counts += [
                'Lahan praktik' => PracticeSite::count(),
                'Program studi' => StudyProgram::count(),
                'Fasilitas' => Facility::count(),
                'Pengguna' => User::count(),
            ];
        }

        return view('admin.dashboard', compact('counts'));
    }
}
