<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_criteria', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('study_id');
            $table->string('code', 16);
            $table->string('name', 150);
            $table->string('attr_kind', 16);
            $table->decimal('weight', 8, 4);
            $table->string('unit_label', 60)->nullable();
            $table->string('input_mode', 20)->default('numeric_rule');
            $table->text('direction_note')->nullable();
            $table->integer('sort_seq')->default(1);
            $table->timestamps();

            $table->index('study_id', 'idx_crit_study');
            $table->unique(['study_id', 'code'], 'uq_crit_study_code');
            $table->foreign('study_id', 'fk_crit_study')
                ->references('id')->on('dss_studies')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_criteria');
    }
};
