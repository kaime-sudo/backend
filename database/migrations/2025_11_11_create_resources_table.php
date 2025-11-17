<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_url')->nullable(); // ex: '/docs/guide-fr.pdf'
            $table->string('type'); // 'PDF', 'lien', 'vidéo'
            $table->string('language')->default('fr'); // 'fr', 'en'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('resources');
    }
};