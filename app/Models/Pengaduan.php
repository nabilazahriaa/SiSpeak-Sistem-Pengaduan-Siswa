<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'kategori_id',
        'judul',
        'isi',
        'bukti',
        'status',
        'jenis',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }

    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class);
    }

    public static function autoUpdateStatus(): int
    {
        return self::where('status', 'baru')
            ->where('created_at', '<', now()->subHours(24))
            ->update(['status' => 'menunggu']);
    }
}