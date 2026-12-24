<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesMedia;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $facilities = Facility::query()
            ->when($search, fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('photo');
        $data['photo_path'] = $this->uploadImage($request->file('photo'), 'facilities');
        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->safe()->except('photo');
        $oldPhoto = $facility->photo_path;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->uploadImage($request->file('photo'), 'facilities');
        }

        $facility->update($data);

        if (isset($data['photo_path']) && $oldPhoto) {
            $this->deleteImage($oldPhoto);
        }

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $photo = $facility->photo_path;
        $facility->delete();
        $this->deleteImage($photo);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
