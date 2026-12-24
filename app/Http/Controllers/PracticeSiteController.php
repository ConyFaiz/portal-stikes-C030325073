<?php

namespace App\Http\Controllers;

use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PracticeSiteController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $programs = StudyProgram::orderBy('name')->get(['id', 'name', 'slug']);
        $cities = PracticeSite::active()->distinct()->orderBy('city')->pluck('city');
        $types = PracticeSite::TYPES;
        $hasFilters = in_array(true, array_map('filled', $filters), true);

        $sites = PracticeSite::active()->with('studyPrograms')
            ->when($filters['q'], fn ($query) => $query->where(fn ($q) => $q
                ->whereLike('name', "%{$filters['q']}%")
                ->orWhereLike('city', "%{$filters['q']}%")))
            ->when($filters['prodi'], fn ($query) => $query->whereHas('studyPrograms', fn ($q) => $q
                ->where('study_programs.slug', $filters['prodi'])))
            ->when($filters['jenis'], fn ($query) => $query->where('type', $filters['jenis']))
            ->when($filters['kota'], fn ($query) => $query->where('city', $filters['kota']))
            ->orderBy('name')->paginate(9)->withQueryString();

        return view('public.practice-sites.index', compact(
            'sites', 'programs', 'cities', 'types', 'filters', 'hasFilters'
        ));
    }

    public function show(string $slug): View
    {
        $site = PracticeSite::active()->with('studyPrograms')
            ->where('slug', $slug)->firstOrFail();
        $others = PracticeSite::active()->with('studyPrograms')
            ->whereKeyNot($site->id)->orderBy('name')->take(3)->get();

        return view('public.practice-sites.show', compact('site', 'others'));
    }

    private function filters(Request $request): array
    {
        // Nilai yang bukan teks, misalnya ?q[]=x, dianggap kosong supaya tidak memicu galat.
        $ambil = fn (string $key) => is_string($request->query($key)) ? trim($request->query($key)) : '';
        $jenis = $ambil('jenis');

        return [
            'q' => $ambil('q'),
            'prodi' => $ambil('prodi'),
            'jenis' => array_key_exists($jenis, PracticeSite::TYPES) ? $jenis : '',
            'kota' => $ambil('kota'),
        ];
    }
}
