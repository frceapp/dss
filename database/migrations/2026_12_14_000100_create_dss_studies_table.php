<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_studies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32);
            $table->string('title', 180);
            $table->string('subject_label', 160)->nullable();
            $table->string('author_note', 180)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('code', 'uq_study_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_studies');
    }
};
