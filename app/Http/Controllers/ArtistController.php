<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artist;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::all();
        // dd($artists);
        return view('artist.index', compact('artists'));
    }

    public function create()
    {
        return view('artist.create');
    }

    public function store(Request $request)
    {
        $name = trim($request->artist_name);
        $country = $request->country;
        $image = $request->img_path;

        $artist = new Artist();
        $artist->artist_name = $name;
        $artist->country = $country;
        $artist->img_path = $image;
        $artist->save();
        return redirect('/artists');


        // dd($artist);
    }

    public function edit($id)
    {
        $artist = Artist::find($id);
        return view('artist.edit', compact('artist'));

        // dd($artist->artist_name);
    }
    public function update(Request $request, $id)
    {
        $artist = Artist::find($id);
        $artist->artist_name = trim($request->artist_name);
        $artist->country = $request->country;
        $artist->img_path = $request->img_path;
        $artist->save();
        return redirect('/artists');
        // dd($artist);
        // dd($request, $id);
    }
    public function delete($id)
    {
        Artist::destroy($id);
        return redirect('/artists');
    }
}