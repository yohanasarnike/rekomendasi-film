<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $table = 'film';
    protected $primaryKey = 'id_film';
    public $timestamps = false;

    protected $fillable = [
        'judul_film',
        'tahun_rilis',
        'rating',
        'durasi_film',
        'sinopsis_film',
        'poster',
        'bahasa',
        'platform',
    ];

    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'film_genre', 'id_film', 'id_genre');
    }
}