<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('job_title');
            $table->enum('opportunity_type', ['job', 'internship', 'tamheer', 'coop'])->default('job');
            $table->enum('status', [
                'not_applied',
                'applied',
                'under_review',
                'test',
                'interview',
                'accepted',
                'rejected',
                'withdrawn',
            ])->default('applied');
            $table->string('job_url')->nullable();
            $table->date('closing_date')->nullable();
            $table->dateTime('test_date')->nullable();
            $table->dateTime('interview_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('opportunity_type');
            $table->index('organization_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
