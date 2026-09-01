<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publication_authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained('publications')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->unsignedInteger('author_order')->default(1); // Urutan penulis (Penulis 1, 2, dst)
            $table->timestamps();

            $table->unique(['publication_id', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_authors');
    }
};