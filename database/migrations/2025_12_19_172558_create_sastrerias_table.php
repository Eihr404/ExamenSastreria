<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sastrerias', function (Blueprint $table) {
            $table->id();
            $table->string('cedula',10);
            $table->string('cliente',50);
            $table->string('tipo',20);
            $table->string('arreglo',40);
            $table->string('telefono',10);
            $table->string('estado',20);
            $table->string('observaciones',100)->nullable();
            $table->dateTime('fechaEntrega')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sastrerias');
    }
};
