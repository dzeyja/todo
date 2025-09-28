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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('subtitle');
            $table->string('img')->nullable();
            $table->integer('views')->default(0);
            $table->date('created_at');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->json('blocks');
            $table->json('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
