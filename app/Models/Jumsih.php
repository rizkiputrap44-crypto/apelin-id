<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jumsih extends Model
{
    use HasFactory;

    protected $table = 'jumsihs';

    protected $fillable = [
        'nama',
        'keterangan',
        'alasan',
        'tanggal',
        'jam',
        'hari',
    ];
}
