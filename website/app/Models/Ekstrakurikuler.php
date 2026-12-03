<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $table = 'ekstrakurikuler';

    protected $fillable = ['nama', 'total_siswa', 'kelas_7', 'kelas_8', 'kelas_9'];
}