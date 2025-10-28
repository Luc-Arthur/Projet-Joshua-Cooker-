<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bibliography;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BibliographyController extends Controller
{
    public function index()
    {
        $items = Bibliography::orderBy('display_order')->get();
        return view('admin.bibliographies.index', compact('items'));
    }

    public function create()
    {
        return view('admin.bibliographies.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('bibliographies', 'public');
            $validatedData['image_path'] = $path;
        }

        Bibliography::create($validatedData);

        return redirect()->route('admin.bibliographies.index')->with('success', 'Entrée ajoutée avec succès.');
    }

    public function edit(Bibliography $bibliography)
    {
        return view('admin.bibliographies.edit', ['item' => $bibliography]);
    }

    public function update(Request $request, Bibliography $bibliography)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_path' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            Storage::disk('public')->delete($bibliography->image_path);
            $path = $request->file('image_path')->store('bibliographies', 'public');
            $validatedData['image_path'] = $path;
        }

        $bibliography->update($validatedData);

        return redirect()->route('admin.bibliographies.index')->with('success', 'Entrée modifiée avec succès.');
    }

    public function destroy(Bibliography $bibliography)
    {
        Storage::disk('public')->delete($bibliography->image_path);
        $bibliography->delete();
        return redirect()->route('admin.bibliographies.index')->with('success', 'Entrée supprimée avec succès.');
    }
}
