<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Edad del estudiante (el niño/a cuando la clase es para un hijo/a).
     */
    public function up(): void
    {
        Schema::table('demo_leads', function (Blueprint $table) {
            $table->unsignedTinyInteger('student_age')->nullable()->after('child_name');
        });
    }

    public function down(): void
    {
        Schema::table('demo_leads', function (Blueprint $table) {
            $table->dropColumn('student_age');
        });
    }
};
