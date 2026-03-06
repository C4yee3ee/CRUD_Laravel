<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    public function index()
    {
        $musics = Music::latest()->get();
        return view('music.index', compact('musics'));
    }

    public function create()
    {
        return view('music.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:255'],
        ]);

        Music::create($validated);

        return redirect()
            ->route('music.index')
            ->with('success', 'Music created successfully');
    }

    public function show(Music $music)
    {
        return redirect()->route('music.index');
    }

    public function edit(Music $music)
    {
        return view('music.edit', compact('music'));
    }

    public function update(Request $request, Music $music)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:255'],
        ]);

        $music->update($validated);

        return redirect()
            ->route('music.index')
            ->with('success', 'Music updated successfully');
    }

    public function destroy(Music $music)
    {
        $music->delete();

        return redirect()
            ->route('music.index')
            ->with('success', 'Music deleted successfully');
    }
}
