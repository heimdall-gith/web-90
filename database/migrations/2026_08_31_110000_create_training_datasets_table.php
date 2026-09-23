<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_datasets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prediction_category_id')->nullable()->constrained('prediction_categories')->restrictOnDelete();

            // 11 mata pelajaran
            $table->decimal('bahasa_indonesia', 5, 2)->nullable();
            $table->decimal('bahasa_inggris', 5, 2)->nullable();
            $table->decimal('biologi', 5, 2)->nullable();
            $table->decimal('ekonomi', 5, 2)->nullable();
            $table->decimal('fisika', 5, 2)->nullable();
            $table->decimal('geografi', 5, 2)->nullable();
            $table->decimal('kimia', 5, 2)->nullable();
            $table->decimal('matematika', 5, 2)->nullable();
            $table->decimal('pkn', 5, 2)->nullable();
            $table->decimal('sejarah', 5, 2)->nullable();
            $table->decimal('sosiologi', 5, 2)->nullable();

            // Fitur minat & bakat (JSON untuk fleksibilitas)
            $table->json('interest_features')->nullable();
            $table->json('talent_features')->nullable();

            // Metadata
            $table->string('source', 50)->default('manual_entry');
            $table->string('status', 20)->default('draft');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('prediction_category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_datasets');
    }
};
