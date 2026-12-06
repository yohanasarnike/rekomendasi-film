<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 'genre';
    protected $primaryKey = 'id_genre';
    public $timestamps = false;

    protected $fillable = [
        'nama_genre',
    ];

    public function films()
    {
        return $this->belongsToMany(Film::class, 'film_genre', 'id_genre', 'id_film');
    }
}