<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('presupuestos', function (Blueprint $table) {
            $table->id('id_presupuestos');
            $table->foreignId('proyecto_id')->constrained('proyectos','id_proyectos')->onDelete('cascade');
            $table->string('concepto');
            $table->integer('cantidad');
            $table->decimal('precio_unitario',10,2);
            $table->decimal('total',12,2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('presupuestos');
    }
};
