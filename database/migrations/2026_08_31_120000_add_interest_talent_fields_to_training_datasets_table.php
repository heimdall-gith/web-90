<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_datasets', function (Blueprint $table) {
            $table->decimal('interest_total', 5, 2)->nullable()->after('talent_features');
            $table->decimal('interest_average', 4, 2)->nullable()->after('interest_total');
            $table->decimal('talent_total', 5, 2)->nullable()->after('interest_average');
            $table->decimal('talent_average', 4, 2)->nullable()->after('talent_total');
        });
    }

    public function down(): void
    {
        Schema::table('training_datasets', function (Blueprint $table) {
            $table->dropColumn(['interest_total', 'interest_average', 'talent_total', 'talent_average']);
        });
    }
};
