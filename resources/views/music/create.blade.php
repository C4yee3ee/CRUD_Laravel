@extends('layouts.app')

@section('content')

<div>
    <h2 class="section-title">Create music</h2>

    <form action="{{ route('music.store') }}" method="POST">
        @csrf

        <div class="mb-2">
            <label for="name" class="form-label">Name</label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="Name"
                value="{{ old('name') }}">
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="artist" class="form-label">Artist</label>
            <input
                type="text"
                name="artist"
                id="artist"
                class="form-control @error('artist') is-invalid @enderror"
                placeholder="Artist"
                value="{{ old('artist') }}">
            @error('artist')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="genre" class="form-label">Genre</label>
            <input
                type="text"
                name="genre"
                id="genre"
                class="form-control @error('genre') is-invalid @enderror"
                placeholder="Genre"
                value="{{ old('genre') }}">
            @error('genre')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-outline-dark">Add Music</button>
            <a href="{{ route('music.index') }}" class="btn btn-outline-danger">Cancel</a>
        </div>
    </form>
</div>
@endsection