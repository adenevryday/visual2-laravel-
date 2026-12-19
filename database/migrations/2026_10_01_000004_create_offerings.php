<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('offerings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('lecturer_id')->constrained('users')
                ->restrictOnDelete();
            $table->string('period', 30);
            $table->string('class_name', 20);
            $table->unsignedTinyInteger('credits');
            $table->unsignedSmallInteger('capacity');
            $table->unsignedTinyInteger('day');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->timestamps();
            $table->unique(['course_id','period','class_name']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('offerings');
    }
};