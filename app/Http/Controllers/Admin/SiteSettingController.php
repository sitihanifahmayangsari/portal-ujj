<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteSettingRequest;
use App\Models\SiteSetting;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.edit', [
            'site' => SiteSetting::first() ?? new SiteSetting(),
        ]);
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $site = SiteSetting::firstOrNew([]);
        $data = $request->validated();

        unset($data['hero_image'], $data['rector_image']);

        foreach (['hero_image' => 'hero_image_path', 'rector_image' => 'rector_image_path'] as $input => $column) {
            if ($request->hasFile($input)) {
                $old = $site->{$column};

                if ($old && ! str_starts_with($old, 'images/')) {
                    Storage::disk(Media::disk())->delete($old);
                }

                $data[$column] = Media::store($request->file($input), 'uploads/profile');
            }
        }

        $site->fill($data)->save();

        return redirect()->route('admin.profile.edit')->with('status', 'Profil kampus berhasil diperbarui.');
    }
}
