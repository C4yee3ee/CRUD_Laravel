@extends('layouts.app')

@section('content')
<div>
    <div class="container-fluid mt-4 mb-5 mx-1">
        <h3 class="fw-semibold">Music Gallery</h3>
    </div>

    <div class="row">
        <div class="col-lg-7 mx-auto mb-2">

            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif

            <h2 class="fw-bold">Music</h2>

            <div class="mb-2">
                <a href="{{ route('music.create') }}" class="btn btn-outline-dark btn-sm">
                    Create music
                </a>
            </div>

            @foreach ($musics as $music)

            <div class="card mb-3">
                <div class="card-body d-flex justify-content-between align-items-start py-3">

                    <div>
                        <h5 class="fw-bold mb-1">{{ $music->name }}</h5>
                        <div class="small text-muted">{{ $music->artist }}</div>
                        <div class="small">{{ $music->genre }}</div>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-outline-dark btn-sm dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown">
                            Actions
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('music.edit', $music->id) }}">
                                    Edit
                                </a>
                            </li>

                            <li>
                                <form action="{{ route('music.destroy', $music->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dropdown-item">Delete</button>
                                </form>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

            @endforeach

        </div>
    </div>
</div>

@endsection