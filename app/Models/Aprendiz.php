<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Aprendiz extends Model
{
    //
    use HasFactory;

    protected $table = "aprendices";
    protected $fillable = ['nombre','documento','correo','ficha_id'];
}
