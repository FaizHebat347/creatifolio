<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    // menggunakan guarded, cukup masukkan data yang kita tidak ingin masukkan ke dalam proses must assigment
    protected $guarded = [
        'id'
    ];

}
