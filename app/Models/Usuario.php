<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ necesario
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable; // ✅ agrega HasFactory aquí

    protected $table = 'users';
    protected $primaryKey = 'id_usuario';
    protected $fillable = ['nombre', 'email', 'password', 'id_rol'];
    protected $hidden = ['password', 'remember_token'];

    // Usuario pertenece a un rol
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    // Usuario tiene muchos proyectos
    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'id_usuario', 'id_usuario');
    }
}
