<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Empleado extends Model
{
    protected $table = 'empleados';
    use HasFactory;
    protected $fillable = [
        'nombre',
        'telefono',
        'email',
        'direccion',
        'foto',
    ];
}
