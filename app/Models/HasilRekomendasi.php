<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilRekomendasi extends Model
{
    protected $table = 'hasil_rekomendasi';
    public $timestamps = false;

    protected $fillable = [
        'id_preferensi',
        'id_film',
        'jaccard_score',
        'cosine_score',
        'final_score',
        'rank_position',
    ];

    public function film()
    {
        return $this->belongsTo(Film::class, 'id_film', 'id_film');
    }

    public function preferensi()
    {
        return $this->belongsTo(Preferensi::class, 'id_preferensi', 'id_preferensi');
    }
}