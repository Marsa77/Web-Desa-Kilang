<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('village_documents', function (Blueprint $table) {
            $table->id();
            $table->string('category', 50);
            $table->string('title');
            $table->unsignedSmallInteger('year')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->index(['category', 'year']);
            $table->index('published');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('village_documents');
    }
};
