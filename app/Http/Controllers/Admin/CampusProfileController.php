<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\CampusProfileRequest;
use App\Models\CampusProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CampusProfileController extends Controller
{
    use HandlesMedia;

    public function edit(): View
    {
        $profile = CampusProfile::firstOrNew();

        return view('admin.campus-profile.edit', compact('profile'));
    }

    public function update(CampusProfileRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('head_photo');
        $profile = CampusProfile::firstOrNew();
        $oldPhoto = $profile->head_photo_path;

        if ($request->hasFile('head_photo')) {
            $data['head_photo_path'] = $this->uploadImage($request->file('head_photo'), 'campus-profile');
        }

        $profile->fill($data)->save();

        if (isset($data['head_photo_path']) && $oldPhoto) {
            $this->deleteImage($oldPhoto);
        }

        return redirect()->route('admin.campus-profile.edit')->with('status', 'Profil kampus berhasil diperbarui.');
    }
}
