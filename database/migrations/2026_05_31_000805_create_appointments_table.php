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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Relacionamento com o Usuário (Cliente)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Relacionamento com o Serviço
            $table->foreignId('service_id')->constrained()->onDelete('cascade');

            // Data e Hora do agendamento
            $table->dateTime('date_time');

            // Status do agendamento (pendente, confirmado, cancelado)
            $table->string('status')->default('pending');

            $table->text('notes')->nullable(); // Observações extras
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
