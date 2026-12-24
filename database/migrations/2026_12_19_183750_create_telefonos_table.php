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
        Schema::create('telefonos', function (Blueprint $table) {
            $table->id();
            $table->string('modelo',100)->unique;
            $table->foreignId('marca_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('almacenamiento');
            $table->string('color',30);
            $table->decimal('precio', 7, 2);
            $table->unsignedTinyInteger('descuento')->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->date('lanzamiento')->nullable();
            $table->boolean('destacado')->default(false);
            $table->string('imagen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telefonos');
    }
};
