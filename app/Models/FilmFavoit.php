<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoritFilm extends Model
{
    protected $table = 'favorit_film';

    protected $primaryKey = 'id_favorit';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_film',
        'tanggal_favorit'
    ];
}