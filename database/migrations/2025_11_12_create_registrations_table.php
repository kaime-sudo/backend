<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('workshop_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('confirmé'); // 'confirmé', 'annulé', 'liste_attente'
            $table->timestamps();

            $table->unique(['user_id', 'workshop_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('registrations');
    }
};