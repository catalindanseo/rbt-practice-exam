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
        Schema::table('exams', function (Blueprint $table) {
            //exams with a duration are timed and only show the results at the end
            $table->unsignedSmallInteger('duration_minutes')->nullable()->after('description');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->string('domain', 64)->nullable()->index()->after('exam_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex(['domain']);
            $table->dropColumn('domain');
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn('duration_minutes');
        });
    }
};
