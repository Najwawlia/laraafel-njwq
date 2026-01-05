<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class FilmController extends Controller
{
    public function index(): view
    {
        //$film = DB::table("shoes")->get();
        //$films = Film::all();
        //$film = Film::getAllFilm()->get();
        $film = DB::select("select * from film");
        return view('admin.katalog_film', compact('films'));
    }
}
