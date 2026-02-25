<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarjeta extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'cedula',
        'nombre',
        'codigo',
        'created_at'
    ];
}
