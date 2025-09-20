<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApelBulanan extends Model
{
    use HasFactory;

    protected $table = 'apel_bulanan';
    protected $fillable = [
        'nama', 'keterangan', 'alasan', 'tanggal', 'jam', 'hari'
    ];
}
