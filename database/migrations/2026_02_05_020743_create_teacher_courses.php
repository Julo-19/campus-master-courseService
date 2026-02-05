<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teacher_courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('teacher_id');
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->timestamps();

            // Optionnel si users_cm existe sur ce service
            // $table->foreign('teacher_id')->references('id')->on('users_cm')->onDelete('cascade');
});
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_courses');
    }
};
