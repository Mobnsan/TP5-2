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
        Schema::create('examens', function (Blueprint $table) {
            $table->id();
            $table->string("code_module",5)->unique();
            $table->string("titre_module",100);
            $table->string("filiere",150);
            $table->enum("type",['théorique','pratique','synthèse']);
            $table->integer("duree")->nullable()->default(150);
            $table->date('date_examen');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examens');
    }
};
