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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('client_id')->nullable();
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');

            $table->string('photo_path')->nullabe();
            $table->string('name');
            $table->string('specie')->nullabe();
            $table->string('breed')->nullabe();
            $table->string('color')->nullabe();
            $table->decimal('height',12,3)->nullabe();
            $table->decimal('weight',12,3)->nullabe();
            $table->string('gender')->nullabe();
            $table->date('birth_date')->nullabe();
            $table->string('father')->nullabe();
            $table->string('mother')->nullabe();
            $table->string('observations')->nullabe();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
