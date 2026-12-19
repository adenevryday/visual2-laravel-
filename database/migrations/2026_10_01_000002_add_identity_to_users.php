<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('student_no', 30)->nullable()->unique();
            $table->string('staff_no', 30)->nullable()->unique();
        });
    }
    public function down(): void {
        Schema::table('users', fn (Blueprint $t) =>
            $t->dropColumn(['student_no','staff_no']));
    }
};