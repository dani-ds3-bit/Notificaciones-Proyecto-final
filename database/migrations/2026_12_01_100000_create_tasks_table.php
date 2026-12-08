<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('name');
            $table->text('description');

            // puede quedar sin asignar al principio y si se borra el usuario queda en null
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('status', ['agendado', 'en_proceso', 'en_revision', 'finalizado'])
                  ->default('agendado');

            $table->decimal('estimated_hours', 6, 2);
            $table->decimal('actual_hours', 6, 2)->nullable(); // se llena hasta finalizar la tarea

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
