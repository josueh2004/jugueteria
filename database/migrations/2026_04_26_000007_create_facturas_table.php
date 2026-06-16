<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 20)->unique();
            $table->date('fecha');
            $table->foreignId('idcliente')->constrained('clientes')->onDelete('restrict');
            $table->foreignId('idpedido')->constrained('pedidos')->onDelete('restrict');
            $table->foreignId('idformapago')->constrained('formaspago')->onDelete('restrict');
            $table->foreignId('idestado')->constrained('estadofacturas')->onDelete('restrict');
            $table->decimal('total', 12, 2);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};