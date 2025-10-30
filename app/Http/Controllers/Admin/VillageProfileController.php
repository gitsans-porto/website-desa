<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;

class VillageProfileController extends Controller
{
    public function edit()
    {
        $profile = VillageProfile::firstOrNew();
        return view('admin.village-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = VillageProfile::firstOrCreate([]);
        $data = $request->validate([
            'village_name' => 'required|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'history' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'map_embed_code' => 'nullable|string',
        ]);

        $profile->update($data);
        return redirect()->route('admin.village-profile.edit')->with('success', 'Profil Desa berhasil diperbarui!');
    }
}
