<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('alternative_id');
            $table->unsignedBigInteger('criterion_id');
            $table->decimal('raw_number', 16, 4)->nullable();
            $table->string('raw_text', 120)->nullable();
            $table->integer('score_val');
            $table->boolean('is_manual')->default(false);
            $table->timestamps();

            $table->index('alternative_id', 'idx_eval_alt');
            $table->index('criterion_id', 'idx_eval_crit');
            $table->unique(['alternative_id', 'criterion_id'], 'uq_eval_alt_crit');
            $table->foreign('alternative_id', 'fk_eval_alt')
                ->references('id')->on('dss_alternatives')
                ->onDelete('cascade');
            $table->foreign('criterion_id', 'fk_eval_crit')
                ->references('id')->on('dss_criteria')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_evaluations');
    }
};
