<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
{
    Schema::create('alojamentos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cidade_id')->constrained('cidades')->onDelete('cascade');
        $table->string('nome');
        $table->string('morada');
        $table->string('tipologia');
        $table->decimal('preco_noite', 8, 2);
        $table->unsignedInteger('capacidade');
        $table->text('descricao');
        $table->timestamps();
    });
}

    
    public function down(): void
    {
        Schema::dropIfExists('alojamentos');
    }
};
