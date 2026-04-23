<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KelompokEdukasi extends Model
{
    use SoftDeletes;

    protected $table = 'kelompok_edukasi_t';
    protected $primaryKey = 'kelompok_edukasi_id';

    protected $fillable = [
        'kode_kelompok',
        'nama_kelompok',
        'is_active',
        'is_delete',
        'create_loginpemakai_id',
        'update_loginpemakai_id',
        'delete_loginpemakai_id'
    ];
}
