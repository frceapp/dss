<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_score_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('criterion_id');
            $table->integer('score_val');
            $table->string('range_label', 120);
            $table->string('qual_label', 60);
            $table->decimal('min_num', 16, 4)->nullable();
            $table->decimal('max_num', 16, 4)->nullable();
            $table->boolean('min_inclusive')->default(true);
            $table->boolean('max_inclusive')->default(true);
            $table->timestamps();

            $table->index('criterion_id', 'idx_rule_crit');
            $table->unique(['criterion_id', 'score_val'], 'uq_rule_crit_score');
            $table->foreign('criterion_id', 'fk_rule_crit')
                ->references('id')->on('dss_criteria')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_score_rules');
    }
};
