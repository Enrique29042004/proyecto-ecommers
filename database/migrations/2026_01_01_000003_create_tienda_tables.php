<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60)->unique();
            $table->string('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete(); // vendedor
            $table->string('nombre', 120);
            $table->text('descripcion');
            $table->decimal('precio', 10, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->timestamps();
        });

        // Pivote N:M producto <-> categoria
        Schema::create('categoria_producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->unique(['categoria_id', 'producto_id']);
        });

        Schema::create('producto_imagenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->string('ruta'); // relativa al disco "public"
            $table->timestamps();
        });

        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('comprador_id')->constrained('usuarios')->cascadeOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('total', 10, 2);
            $table->enum('estado', ['pendiente', 'validada'])->default('pendiente');
            $table->string('ticket_path')->nullable(); // relativa al disco "privado"
            $table->foreignId('validada_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamp('validada_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
        Schema::dropIfExists('producto_imagenes');
        Schema::dropIfExists('categoria_producto');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorias');
    }
};
