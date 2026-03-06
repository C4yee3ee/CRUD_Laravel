@extends('layouts.app')

@section('content')
@if (session('success'))
<div class="alert alert-success mb-2">
    {{ session('success') }}
</div>
@endif
<h2 class="section-title">Music</h2>

<div class="mb-2">
    <a href="{{ route('music.create') }}" class="btn btn-outline-secondary">Create music</a>
</div>

@forelse ($musics as $music)
<div class="music-card d-flex justify-content-between align-items-start">
    <div>
        <div class="music-title">{{ $music->name }}</div>
        <div class="music-meta">{{ $music->artist }}</div>
        <div class="music-genre">{{ $music->genre }}</div>
    </div>

    <div class="dropdown">
        <button class="btn btn-outline-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Actions
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="{{ route('music.edit', $music->id) }}">Edit</a>
            </li>
            <li>
                <form action="{{ route('music.destroy', $music->id) }}" method="POST" onsubmit="return confirm('Delete this music?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item">Delete</button>
                </form>
            </li>
        </ul>
    </div>
</div>
@empty
<div class="alert alert-light border">No music added yet.</div>
@endforelse
@endsection