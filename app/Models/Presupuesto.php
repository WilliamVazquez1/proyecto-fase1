<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
    use HasFactory;

    protected $table = 'presupuestos';
    protected $primaryKey = 'id_presupuestos';
    protected $fillable = ['proyecto_id', 'concepto', 'cantidad', 'precio_unitario', 'total'];

    // Relación inversa N:1 → Presupuesto pertenece a un proyecto
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id', 'id_proyectos');
    }
}
