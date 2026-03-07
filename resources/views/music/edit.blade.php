@extends('layouts.app')

@section('content')
<div>
    <div class="container-fluid mt-4 mb-4 mx-1">
        <h3 class="fw-semibold">Actor music</h3>
    </div>
    <div class="row">
        <div class="col-lg-8 mx-auto">

            <h3 class="fw-bold mb-3">Edit music</h3>

            <form action="{{ route('music.update', $music->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control form-control-sm @error('name') is-invalid @enderror"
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
                        class="form-control form-control-sm @error('artist') is-invalid @enderror"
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
                        class="form-control form-control-sm @error('genre') is-invalid @enderror"
                        value="{{ old('genre', $music->genre) }}">
                    @error('genre')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-dark btn-sm">
                        Update Music
                    </button>

                    <a href="{{ route('music.index') }}" class="btn btn-outline-danger btn-sm">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection