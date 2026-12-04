<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Artist;
use Illuminate\Support\Facades\DB;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $albums = Album::all();
        // dd($artists);
        $albums = DB::table('artists as ar')
            ->join('albums as al', 'ar.id', '=', 'al.artist_id')
            ->select('al.id', 'al.album_name', 'ar.artist_name as artist_name', 'al.genre', 'al.date_released')->get();
        return view('album.index', compact('albums'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $artists = Artist::all();
        // dd($artists);
        return view('album.create', compact('artists'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $album = Album::create([
            'album_name' => $request->album_name,
            'genre' => $request->genre,
            'date_released' => $request->date_released,
            'artist_id' => $request->artist_id
        ]);
        return redirect()->route('albums.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // $artists = Artist::all();
        // $album = Album::find($id);
        // SELECT * FROM albums al inner join artists ar on ar.id = al.artist_id where al.id
        $album = DB::table('artists as ar')
            ->join('albums as al', 'ar.id', '=', 'al.artist_id')
            ->where('al.id', $id)
            ->select('al.id', 'al.album_name', 'ar.artist_name as artist_name', 'al.genre', 'al.date_released', 'al.artist_id')->first();
        // dd($album->artist_id);
        $artists = DB::table('artists')->where('id', '<>', $album->artist_id)->get();
        // dd($albums);
        return view('album.edit', compact('artists', 'album'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Album::where('id', $id)
            ->update([
                'album_name' => $request->title,
                'genre' => $request->genre,
                'date_released' => $request->date_released,
                'artist_id' => $request->artist_id,
            ]);

        return redirect()->route('albums.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Album::destroy($id);
        return redirect()->route('albums.index');
    }
}
