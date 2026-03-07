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

        try {
            Music::create($validated);

            return redirect()
                ->route('music.index')
                ->with('success', 'Music created successfully');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to add music');
        }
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

        try {
            $music->update($validated);

            return redirect()
                ->route('music.index')
                ->with('success', 'Music updated successfully');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update music');
        }
    }

    public function destroy(Music $music)
    {
        try {
            $music->delete();

            return redirect()
                ->route('music.index')
                ->with('success', 'Music deleted successfully');
        } catch (\Exception $e) {
            return redirect()
                ->route('music.index')
                ->with('error', 'Failed to delete music');
        }
    }
}
