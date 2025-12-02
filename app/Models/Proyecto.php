<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';
    protected $primaryKey = 'id_proyectos';
    protected $fillable = ['nombre', 'descripcion', 'id_usuario', 'fecha_inicio', 'fecha_fin', 'estado'];

    // Relación inversa N:1 → Proyecto pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    // Relación 1:N → Un proyecto tiene muchos presupuestos
    public function presupuestos()
    {
        return $this->hasMany(Presupuesto::class, 'proyecto_id', 'id_proyectos');
    }
}
