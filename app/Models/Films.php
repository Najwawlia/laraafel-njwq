<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Film extends Model
{
    use HasFactory;

    // Pastikan sesuai dengan nama tabel di database (film atau films)
    protected $table = "films";

    protected $fillable = [
       'judul_film',
       'tahun_rilis',
       'durasi_film',
       'sinopsis',
    ];

    public static function getAllFilms() 
    {
        return DB::table("films");

        // atau lebih simple pakai Eloquent
        // return self::all();
    }
}
