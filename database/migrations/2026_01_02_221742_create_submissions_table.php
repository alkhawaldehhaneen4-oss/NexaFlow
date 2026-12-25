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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('student_name')->nullable();
            $table->string('type')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('summary')->nullable();
            $table->text('fields')->nullable(); // لتخزين بيانات JSON
            $table->timestamps(); // created_at و updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
