<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preferensi extends Model
{
    use HasFactory;

    protected $table = 'preferensi';
    protected $primaryKey = 'id_preferensi';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'genre_preferensi',
        'min_tahun',
        'max_tahun',
        'min_rating',
        'bahasa_preferensi',
        'max_durasi',
    ];

    protected function casts(): array
    {
        return [
            'genre_preferensi' => 'array',
        ];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}