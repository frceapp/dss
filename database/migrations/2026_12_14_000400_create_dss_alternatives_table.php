<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_alternatives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('study_id');
            $table->string('code', 16);
            $table->string('name', 160);
            $table->string('spec_summary', 200)->nullable();
            $table->text('notes')->nullable();
            $table->integer('sort_seq')->default(1);
            $table->timestamps();

            $table->index('study_id', 'idx_alt_study');
            $table->unique(['study_id', 'code'], 'uq_alt_study_code');
            $table->foreign('study_id', 'fk_alt_study')
                ->references('id')->on('dss_studies')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_alternatives');
    }
};
