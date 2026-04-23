<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ppid extends Model
{
    protected $table = 'ppid_t'; // karena pakai search_path = website
    protected $primaryKey = 'ppid_id';

    protected $fillable = [
        'kode_ppid',
        'nama_ppid',
        'jenis_ppid',
        'file_ppid',
        'jenis_file',
        'ukuran_file',
        'create_loginpemakai_id',
        'update_loginpemakai_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];
}
