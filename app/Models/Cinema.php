<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // mendaftarkan softdelete
    use SoftDeletes;
    protected $fillable = ['name', 'location']; // mendaftarkan kolom agar data2 tsb bisa diisi

}
