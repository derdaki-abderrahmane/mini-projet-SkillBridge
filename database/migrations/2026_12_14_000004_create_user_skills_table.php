<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Table pivot users <-> skills. type = offered (je maîtrise) ou wanted (je veux apprendre).
return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10)->index();
            $table->string('level', 20)->default('debutant');
            $table->timestamps();
            $table->unique(['user_id', 'skill_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_skills');
    }
};
