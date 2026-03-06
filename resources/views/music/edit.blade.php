@extends('layouts.app')

@section('content')

<div class="top-bar">
    <h1 class="display-6 fw-normal m-0">Actor music</h1>
</div>
<h2 class="section-title">Edit music</h2>

<form action="{{ route('music.update', $music->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Name"
            value="{{ old('name', $music->name) }}">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="artist" class="form-label">Artist</label>
        <input
            type="text"
            name="artist"
            id="artist"
            class="form-control @error('artist') is-invalid @enderror"
            placeholder="Artist"
            value="{{ old('artist', $music->artist) }}">
        @error('artist')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="genre" class="form-label">Genre</label>
        <input
            type="text"
            name="genre"
            id="genre"
            class="form-control @error('genre') is-invalid @enderror"
            placeholder="Genre"
            value="{{ old('genre', $music->genre) }}">
        @error('genre')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-outline-secondary">Update Music</button>
        <a href="{{ route('music.index') }}" class="btn btn-cancel">Cancel</a>
    </div>
</form>
@endsection