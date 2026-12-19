<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->unique()->constrained()
                ->restrictOnDelete();
            $table->decimal('assignment', 5, 2);
            $table->decimal('midterm', 5, 2);
            $table->decimal('final_exam', 5, 2);
            $table->decimal('final_score', 5, 2);
            $table->string('letter', 1);
            $table->unsignedTinyInteger('point');
            $table->boolean('published')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('grades');
    }
};