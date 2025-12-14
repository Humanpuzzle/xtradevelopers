<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

// - név (min. 5 karakter)
// - dátum (kötelező, és csak jövőbeli lehet, output szépen formázva pl „2024.05.20. 18:00”)
// - leírás (max. 5000 karakter)
// - limit (min. 1)
// - kép (opcionális, csak képfájl, ha nincs feltöltve: legyen alapértelmezett placeholder), max 3MB

    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->unsignedInteger('limit');
            $table->dateTime('starts_at');
            $table->string('image_path')->nullable();

            $table->softDeletes();
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
