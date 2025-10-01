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
       Schema::create('applications', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // étudiant qui postule
        $table->unsignedBigInteger('offer_id'); // offre ciblée
        $table->text('motivation')->nullable(); // lettre ou message
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
    }); //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
