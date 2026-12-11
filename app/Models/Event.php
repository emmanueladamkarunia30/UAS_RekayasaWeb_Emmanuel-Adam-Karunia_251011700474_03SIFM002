<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'id_event';

    protected $fillable = [
        'gambar', 'nama_event', 'tanggal', 'tempat',
        'penanggung_jawab', 'cabang_olahraga', 'deskripsi',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public const CABANG = [
        'Basket', 'Biliard', 'Bulutangkis', 'Futsal', 'Lari',
        'Padel', 'Sepak Bola', 'Tenis Meja', 'Tenis', 'Voli',
    ];

    /** Gambar bawaan (public/imags) per cabang olahraga */
    public const GAMBAR_CABANG = [
        'Basket' => 'basket.jpeg',
        'Biliard' => 'biliard.jpeg',
        'Bulutangkis' => 'bulutangkis.jpeg',
        'Futsal' => 'futsal.jpeg',
        'Lari' => 'lari.jpeg',
        'Padel' => 'padel.jpeg',
        'Sepak Bola' => 'sepak-bola.jpeg',
        'Tenis Meja' => 'tenis-meja.jpeg',
        'Tenis' => 'tenis.jpeg',
        'Voli' => 'voli.jpeg',
    ];

    /** URL gambar: hasil upload (uploads/...), gambar bawaan (imags/...), atau logo */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path($this->gambar))) {
            return asset($this->gambar);
        }

        return asset('imags/' . (self::GAMBAR_CABANG[$this->cabang_olahraga] ?? 'logo-sport-event.jpeg'));
    }

    public function getGambarPathAttribute(): ?string
    {
        return ($this->gambar && file_exists(public_path($this->gambar))) ? public_path($this->gambar) : null;
    }
}
