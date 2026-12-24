<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::withCount(['practiceSites' => fn ($query) => $query->active()])
            ->orderBy('name')->get();

        return view('public.study-programs.index', compact('programs'));
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::where('slug', $slug)->firstOrFail();
        $sites = $program->practiceSites()->active()->orderBy('name')->get();
        $others = StudyProgram::whereKeyNot($program->id)
            ->withCount(['practiceSites' => fn ($query) => $query->active()])
            ->orderBy('name')->get();

        return view('public.study-programs.show', compact('program', 'sites', 'others'));
    }
}
