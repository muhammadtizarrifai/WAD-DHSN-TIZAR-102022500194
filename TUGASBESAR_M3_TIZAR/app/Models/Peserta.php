<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $table = 'participants'; // Menyesuaikan nama tabel di database

    protected $fillable = [
        'name',
        'institution',
        'email',
        'phone',
        'event_name'
    ];
}