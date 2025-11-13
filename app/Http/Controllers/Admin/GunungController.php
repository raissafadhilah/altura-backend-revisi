<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gunung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GunungController extends Controller
{
    public function index()
    {
        $gunungs = Gunung::orderBy('created_at', 'desc')->get();
        return view('admin.gunung.index', compact('gunungs'));
    }

    public function create()
    {
        return view('admin.gunung.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_gunung' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tips' => 'nullable|string',
            'estimasi_pendakian' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('gunung_images', 'public');
            $data['foto'] = $path;
        }

        Gunung::create($data);

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil ditambahkan.');
    }

    public function edit(Gunung $gunung)
    {
        return view('admin.gunung.edit', compact('gunung'));
    }

    public function update(Request $request, Gunung $gunung)
    {
        $data = $request->validate([
            'nama_gunung' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tips' => 'nullable|string',
            'estimasi_pendakian' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($request->hasFile('foto')) {
            if ($gunung->foto && Storage::disk('public')->exists($gunung->foto)) {
                Storage::disk('public')->delete($gunung->foto);
            }

            $path = $request->file('foto')->store('gunung_images', 'public');
            $data['foto'] = $path;
        }

        $gunung->update($data);
        \Cache::forget("weather_gunung_{$gunung->id}");

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil diperbarui.');
    }

    public function destroy(Gunung $gunung)
    {
        if ($gunung->foto && Storage::disk('public')->exists($gunung->foto)) {
            Storage::disk('public')->delete($gunung->foto);
        }

        $gunung->delete();

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil dihapus.');
    }
}
