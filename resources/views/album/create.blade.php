@extends('layouts.base')
@section('content')
    <form action={{ route('albums.store') }} method="POST">
        @csrf
        <div class="form-group">
            <label for="exampleInputEmail1">album name</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                placeholder="Enter artist name" name="album_name">

        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">genre</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Password" name="genre">
        </div>

        <div class="form-group">
            <label for="img_path">Country</label>
            <input type="date" class="form-control" id="img_path" placeholder="image" name="date_released">
        </div>

        <div class="form-group ">
            <label for="fruit-select">Artist</label>
            <select id="fruit-select" name="artist_id" class="form-control form-select">
                @foreach ($artists as $artist)
                    <option value="{{ $artist->id }}">{{ $artist->artist_name }}</option>
                @endforeach


            </select>



            <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
