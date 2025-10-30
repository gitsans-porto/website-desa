<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apparatus;
use Illuminate\Http\Request;

class ApparatusController extends Controller
{
    public function index()
    {
        $apparatuses = Apparatus::orderBy('order')->get();
        return view('admin.apparatuses.index', compact('apparatuses'));
    }

    public function create()
    {
        return view('admin.apparatuses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer|min:0',
        ]);

        $data['order'] = $data['order'] ?? 0;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('apparatuses', 'public');
        }

        Apparatus::create($data);
        return redirect()->route('admin.apparatuses.index')->with('success', 'Aparatur Desa berhasil ditambahkan!');
    }

    public function show(Apparatus $apparatus)
    {
        return view('admin.apparatuses.show', compact('apparatus'));
    }

    public function edit(Apparatus $apparatus)
    {
        return view('admin.apparatuses.edit', compact('apparatus'));
    }

    public function update(Request $request, Apparatus $apparatus)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer|min:0',
        ]);

        $data['order'] = $data['order'] ?? 0;

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($apparatus->photo) {
                \Storage::disk('public')->delete($apparatus->photo);
            }
            $data['photo'] = $request->file('photo')->store('apparatuses', 'public');
        }

        $apparatus->update($data);
        return redirect()->route('admin.apparatuses.index')->with('success', 'Aparatur Desa berhasil diperbarui!');
    }

    public function destroy(Apparatus $apparatus)
    {
        // Hapus foto jika ada
        if ($apparatus->photo) {
            \Storage::disk('public')->delete($apparatus->photo);
        }

        $apparatus->delete();
        return redirect()->route('admin.apparatuses.index')->with('success', 'Aparatur Desa berhasil dihapus!');
    }
}
