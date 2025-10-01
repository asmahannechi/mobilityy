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
        Schema::table('reclamations', function (Blueprint $table) {
            $table->enum('status', ['EN_ATTENTE', 'ACCEPTEE', 'REFUSE'])->default('EN_ATTENTE')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reclamations', function (Blueprint $table) {
            $table->enum('status', ['EN_ATTENTE', 'TRAITE', 'REFUSE'])->default('EN_ATTENTE')->change();
        });
    
    }
};
