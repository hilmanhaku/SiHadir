<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('status', 12)->default('alpa')->change();
            $table->time('late_after')->nullable()->after('recorded_at');
        });

        Schema::table('learning_materials', function (Blueprint $table) {
            $table->boolean('accepts_submissions')->default(false)->after('is_published');
            $table->dateTime('submission_deadline')->nullable()->after('accepts_submissions');
        });

        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->time('late_after');
            $table->string('room', 100)->nullable();
            $table->timestamps();
            $table->index(['classroom_id', 'day_of_week']);
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->text('content');
            $table->dateTime('published_at');
            $table->dateTime('expires_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('teaching_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('journal_date');
            $table->string('period', 50);
            $table->string('topic');
            $table->text('notes')->nullable();
            $table->unsignedInteger('present_count')->default(0);
            $table->unsignedInteger('absent_count')->default(0);
            $table->timestamps();
            $table->unique(['classroom_id', 'subject_id', 'journal_date', 'period'], 'journal_session_unique');
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('semester', 10);
            $table->string('academic_year', 9);
            $table->string('link', 2048)->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->timestamp('submitted_at');
            $table->timestamp('graded_at')->nullable();
            $table->timestamps();
            $table->unique(['learning_material_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('teaching_journals');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('class_schedules');
        Schema::table('learning_materials', function (Blueprint $table) {
            $table->dropColumn(['accepts_submissions', 'submission_deadline']);
        });
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('late_after');
            $table->string('status', 10)->default('alpa')->change();
        });
    }
};
