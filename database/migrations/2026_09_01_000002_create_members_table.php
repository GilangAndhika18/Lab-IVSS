<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')->constrained('positions')->cascadeOnDelete();
            $table->string('name');
            $table->string('identifier')->nullable(); // NIP/NIDN untuk dosen, NIM untuk mahasiswa
            $table->string('email')->unique();
            $table->string('skills')->nullable();
            $table->string('avatar')->nullable();
            $table->string('google_scholar_url')->nullable();
            $table->string('sinta_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};