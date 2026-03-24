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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->enum('type_pointage', ['entree', 'sortie']);
            $table->dateTime('date_heure');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('ip_address')->nullable();
            $table->string('wifi_name')->nullable();
            $table->enum('statut', ['valide', 'refuse', 'en_attente'])->default('en_attente');
            $table->string('motif_refus')->nullable();
            $table->integer('retard_minutes')->default(0);
            $table->enum('source', ['web', 'mobile'])->default('web');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};