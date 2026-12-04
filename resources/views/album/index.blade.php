@extends('layouts.base')
@section('content')
    <h1>album index</h1>
    {{-- {{ $albums }} --}}

    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">album id </th>
                <th scope="col">album name</th>
                <th scope="col">genre</th>
                <th scope="col">date released</th>
                <th scope="col">artist</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($albums as $album)
                <tr>

                    <td>{{ $album->id }}</td>
                    <td>{{ $album->album_name }}</td>
                    <td>{{ $album->genre }}</td>
                    <td>{{ $album->date_released }}</td>
                    <td>{{ $album->artist_name }}</td>
                    <td><a href="{{ route('albums.edit', ['album' => $album->id]) }}"><i class="fas fa-edit"></i></a>

                        <form action="{{ route('albums.destroy', ['album' => $album->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light"><i class="fas fa-trash" style="color:red"></i>
                            </button>
                        </form>

                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
