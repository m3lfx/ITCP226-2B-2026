@extends('layouts.base')

@section('content')
    <div class="container">
        {{-- {{ dd($album, $artists) }} --}}
        <form action="{{ route('albums.update', ['album' => $album->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="album_name" class="form-label">Album Name</label>
                <input type="text" class="form-control" id="album_name" placeholder="album title" name="title"
                    value="{{ $album->album_name }}">
            </div>
            <div class="mb-3">
                <label for="genre" class="form-label">genre</label>
                <input type="text" class="form-control" id="genre" placeholder="kpop pop" name="genre"
                    value="{{ $album->genre }}">
            </div>
            <div class="mb-3">
                <label for="date_released" class="form-label">Date Released</label>
                <input type="date" class="form-control" id="date_released" name="date_released"
                    value="{{ $album->date_released }}">
            </div>
            <div class="mb-3">
                <label for="artists" class="form-label">Pick An Artist</label>
                <select class="form-select form-control" aria-label="Default select example" name="artist_id">
            </div>
            <option selected value="{{ $album->artist_id }}">{{ $album->artist_name }}</option>
            @foreach ($artists as $artist)
                <option value="{{ $artist->id }}">{{ $artist->artist_name }}</option>
            @endforeach
            </select>
            <button class="btn btn-primary" type="submit">update Album</button>
        </form>
    </div>
@endsection
