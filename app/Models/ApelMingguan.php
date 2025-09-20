<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApelMingguan extends Model
{
    use HasFactory;

    protected $table = 'apel_mingguans';

    protected $fillable = [
        'nama',
        'keterangan',
        'alasan',
        'tanggal',
        'jam',
        'hari',
    ];
}
