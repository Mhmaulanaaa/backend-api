<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Role extends Model
{
    protected $table = 'website.role_website_t';
    protected $primaryKey = 'role_id';
    public $timestamps = false;
}
