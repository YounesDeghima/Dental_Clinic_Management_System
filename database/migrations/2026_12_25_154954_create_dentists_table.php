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
        Schema::create('dentists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('specialty',['General_dentistry,Orthodontics,Endodontics,Periodontics,Prosthodontics,Oral and maxillofacial surgery,Pediatric dentistry,Oral medicine and pathology,Oral radiology']);
            $table->enum('color',['Red','Green','Blue','Yellow','Black','White','Brown'])->default('Red');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dentists');
    }
};
