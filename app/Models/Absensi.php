<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensis'; // harus sesuai nama tabel
   protected $fillable = ['nama','keterangan','alasan','jenis','tanggal'];


}

