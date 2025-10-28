<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BioPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BioPhotoController extends Controller
{
    public function index()
    {
        $photos = BioPhoto::orderBy('display_order')->get();
        return view('admin.bio-photos.index', compact('photos'));
    }

    public function create()
    {
        return view('admin.bio-photos.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('bio_photos', 'public');
            $validatedData['image_path'] = $path;
        }

        BioPhoto::create($validatedData);

        return redirect()->route('admin.bio-photos.index')->with('success', 'Photo ajoutée avec succès.');
    }

    public function edit(BioPhoto $bioPhoto)
    {
        return view('admin.bio-photos.edit', ['photo' => $bioPhoto]);
    }

    public function update(Request $request, BioPhoto $bioPhoto)
    {
        $validatedData = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            Storage::disk('public')->delete($bioPhoto->image_path);
            $path = $request->file('image_path')->store('bio_photos', 'public');
            $validatedData['image_path'] = $path;
        }

        $bioPhoto->update($validatedData);

        return redirect()->route('admin.bio-photos.index')->with('success', 'Photo modifiée avec succès.');
    }

    public function destroy(BioPhoto $bioPhoto)
    {
        Storage::disk('public')->delete($bioPhoto->image_path);
        $bioPhoto->delete();
        return redirect()->route('admin.bio-photos.index')->with('success', 'Photo supprimée avec succès.');
    }
}
