<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Presupuesto;
use App\Models\Proyecto;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PresupuestoTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function puede_crear_un_presupuesto()
    {
        $usuario = Usuario::factory()->create();
        $proyecto = Proyecto::factory()->create(['id_usuario' => $usuario->id_usuario]);

        $presupuesto = Presupuesto::create([
            'proyecto_id' => $proyecto->id_proyecto,
            'concepto' => 'Material eléctrico',
            'cantidad' => 5,
            'precio_unitario' => 200,
            'total' => 1000
        ]);

        $this->assertDatabaseHas('presupuestos', [
            'concepto' => 'Material eléctrico'
        ]);
    }
}
