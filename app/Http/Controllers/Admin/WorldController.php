<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\World;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorldController extends Controller
{
    public function index()
    {
        $worlds = World::withCount('levels')->orderBy('order')->get();
        return view('admin.worlds.index', compact('worlds'));
    }

    public function create()
    {
        return view('admin.worlds.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'cover_image' => 'nullable|string',
            'order' => 'required|integer|min:1',
            'min_xp_required' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        World::create($validated);

        return redirect()->route('admin.worlds.index')
            ->with('success', 'Dunia berhasil ditambahkan!');
    }

    public function edit(World $world)
    {
        return view('admin.worlds.edit', compact('world'));
    }

    public function update(Request $request, World $world)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'cover_image' => 'nullable|string',
            'order' => 'required|integer|min:1',
            'min_xp_required' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $world->update($validated);

        return redirect()->route('admin.worlds.index')
            ->with('success', 'Dunia berhasil diperbarui!');
    }

    public function destroy(World $world)
    {
        $world->delete();

        return redirect()->route('admin.worlds.index')
            ->with('success', 'Dunia berhasil dihapus!');
    }

    public function toggleActive(World $world)
    {
        $world->update(['is_active' => !$world->is_active]);

        return back()->with('success', 'Status dunia berhasil diubah!');
    }
}
