<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\PracticeSiteRequest;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PracticeSiteController extends Controller
{
    use HandlesMedia;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $sites = PracticeSite::with('studyPrograms')
            ->when($search, fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.practice-sites.index', compact('sites', 'search'));
    }

    public function create(): View
    {
        $programs = StudyProgram::orderBy('name')->get();

        return view('admin.practice-sites.create', compact('programs'));
    }

    public function store(PracticeSiteRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'programs']);
        $data['is_active'] = $request->boolean('is_active');
        $data['photo_path'] = $this->uploadImage($request->file('photo'), 'practice-sites');
        $site = PracticeSite::create($data);
        $this->syncPrograms($site, $request->input('programs', []));

        return redirect()->route('admin.practice-sites.index')->with('status', 'Lahan praktik berhasil ditambahkan.');
    }

    public function edit(PracticeSite $practiceSite): View
    {
        $practiceSite->load('studyPrograms');
        $programs = StudyProgram::orderBy('name')->get();

        return view('admin.practice-sites.edit', compact('practiceSite', 'programs'));
    }

    public function update(PracticeSiteRequest $request, PracticeSite $practiceSite): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'programs']);
        $data['is_active'] = $request->boolean('is_active');
        $oldPhoto = $practiceSite->photo_path;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->uploadImage($request->file('photo'), 'practice-sites');
        }

        $practiceSite->update($data);
        $this->syncPrograms($practiceSite, $request->input('programs', []));

        if (isset($data['photo_path']) && $oldPhoto) {
            $this->deleteImage($oldPhoto);
        }

        return redirect()->route('admin.practice-sites.index')->with('status', 'Lahan praktik berhasil diperbarui.');
    }

    public function destroy(PracticeSite $practiceSite): RedirectResponse
    {
        $photo = $practiceSite->photo_path;
        $practiceSite->delete();
        $this->deleteImage($photo);

        return redirect()->route('admin.practice-sites.index')->with('status', 'Lahan praktik berhasil dihapus.');
    }

    private function syncPrograms(PracticeSite $site, array $programs): void
    {
        $sync = [];

        foreach ($programs as $id => $row) {
            $sync[$id] = ['quota' => (int) $row['quota']];
        }

        $site->studyPrograms()->sync($sync);
    }
}
