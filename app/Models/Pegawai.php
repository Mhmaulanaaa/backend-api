<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Pegawai extends Model
{
    protected $table = 'website.pegawai_m';
    protected $primaryKey = 'pegawai_id';
    public $timestamps = false;
}
