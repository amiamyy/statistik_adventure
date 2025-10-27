<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\World;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LevelController extends Controller
{
    public function index()
    {
        $levels = Level::with('world')->withCount('questions')->orderBy('world_id')->orderBy('order')->get();
        return view('admin.levels.index', compact('levels'));
    }

    public function create()
    {
        $worlds = World::orderBy('order')->get();
        $levels = Level::orderBy('order')->get();
        return view('admin.levels.create', compact('worlds', 'levels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'world_id' => 'required|exists:worlds,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'story_intro' => 'nullable|string',
            'difficulty' => 'required|in:easy,medium,hard',
            'order' => 'required|integer|min:1',
            'max_score' => 'required|integer|min:0',
            'max_xp' => 'required|integer|min:0',
            'time_limit' => 'required|integer|min:30',
            'unlock_after_level_id' => 'nullable|exists:levels,id',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        Level::create($validated);

        return redirect()->route('admin.levels.index')
            ->with('success', 'Level berhasil ditambahkan!');
    }

    public function edit(Level $level)
    {
        $worlds = World::orderBy('order')->get();
        $levels = Level::where('id', '!=', $level->id)->orderBy('order')->get();
        return view('admin.levels.edit', compact('level', 'worlds', 'levels'));
    }

    public function update(Request $request, Level $level)
    {
        $validated = $request->validate([
            'world_id' => 'required|exists:worlds,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'story_intro' => 'nullable|string',
            'difficulty' => 'required|in:easy,medium,hard',
            'order' => 'required|integer|min:1',
            'max_score' => 'required|integer|min:0',
            'max_xp' => 'required|integer|min:0',
            'time_limit' => 'required|integer|min:30',
            'unlock_after_level_id' => 'nullable|exists:levels,id',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $level->update($validated);

        return redirect()->route('admin.levels.index')
            ->with('success', 'Level berhasil diperbarui!');
    }

    public function destroy(Level $level)
    {
        $level->delete();

        return redirect()->route('admin.levels.index')
            ->with('success', 'Level berhasil dihapus!');
    }

    public function toggleActive(Level $level)
    {
        $level->update(['is_active' => !$level->is_active]);

        return back()->with('success', 'Status level berhasil diubah!');
    }
}
