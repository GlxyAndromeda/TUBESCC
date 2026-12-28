<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $fillable = ['mata_kuliah_id', 'nama_kelas', 'hari', 'jam_mulai', 'jam_selesai', 'kuota', 'terisi'];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }
}