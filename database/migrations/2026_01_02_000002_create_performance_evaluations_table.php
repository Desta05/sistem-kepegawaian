<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('evaluator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('hr_verifier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('period');
            $table->date('evaluation_date');
            $table->text('self_assessment');
            $table->string('evidence_file')->nullable();
            $table->text('manager_notes')->nullable();
            $table->text('hr_notes')->nullable();
            $table->decimal('total_score', 5, 2)->nullable();
            $table->string('grade', 5)->nullable();
            $table->enum('status', ['submitted', 'reviewed', 'revision', 'approved', 'rejected'])->default('submitted');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_evaluations');
    }
};
