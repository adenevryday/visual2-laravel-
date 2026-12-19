<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('offering_id')->constrained()
                ->restrictOnDelete();
            $table->string('period', 30);
            $table->string('course_code', 20);
            $table->string('course_name', 100);
            $table->unsignedTinyInteger('credits');
            $table->string('status', 20)->default('pending');
            $table->string('reason', 255)->nullable();
            $table->foreignId('decided_by')->nullable()
                ->constrained('users')->restrictOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
            $table->unique(['student_id','offering_id']);
            $table->index(['student_id','period','status']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('enrollments');
    }
};