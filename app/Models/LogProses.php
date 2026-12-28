<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogProses extends Model
{
    protected $table = 'log_proses';
    protected $fillable = ['user_id', 'kategori', 'proses', 'jenis', 'mata_kuliah', 'pengguna', 'deskripsi'];
}