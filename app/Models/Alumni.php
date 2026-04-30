<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';

    protected $fillable = [
        'nama', 'nim', 'tahun_masuk', 'tanggal_lulus', 'fakultas', 'prodi',
        'email', 'no_hp', 'linkedin', 'instagram', 'facebook', 'tiktok',
        'tempat_kerja', 'alamat_kerja', 'posisi', 'status_kerja',
        'sosmed_perusahaan', 'status_tracking'
    ];

    // Kembalikan ke default, tidak ada accessor khusus
    public function getLinkedinAttribute($value)
    {
        return $value;
    }

    public function getInstagramAttribute($value)
    {
        return $value;
    }

    public function getFacebookAttribute($value)
    {
        return $value;
    }

    public function getTiktokAttribute($value)
    {
        return $value;
    }

    public function getEmailAttribute($value)
    {
        return $value;
    }

    public function getNoHpAttribute($value)
    {
        return $value;
    }

    public function getTempatKerjaAttribute($value)
    {
        return $value;
    }

    public function getSosmedPerusahaanAttribute($value)
    {
        return $value;
    }
}
