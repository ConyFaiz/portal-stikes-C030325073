<?php

namespace App\Http\Controllers;

use App\Models\CampusProfile;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profile = CampusProfile::first();

        return view('public.profile', compact('profile'));
    }
}
