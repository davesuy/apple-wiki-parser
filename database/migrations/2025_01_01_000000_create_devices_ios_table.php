<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('devices__ios', function (Blueprint $table) {
            $table->id();
            $table->string('generation', 64)->default('');
            $table->string('a_number', 244)->default('');
            $table->string('bootrom', 64)->default('');
            $table->string('fcc_id', 64)->default('');
            $table->string('internal_name', 64)->default('');
            $table->string('identifier', 32)->default('');
            $table->string('finish', 32)->default('');
            $table->string('capacity', 8)->default('');
            $table->string('model', 16)->default('');

            // Indexes as per original schema
            $table->index('model');
            $table->index('identifier');

            // Additional unique constraint to prevent duplicate entries
            // Composite unique index on model + identifier + finish + capacity
            // This helps avoid importing the same device variant multiple times
            $table->unique(['model', 'identifier', 'finish', 'capacity'], 'unique_device_variant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices__ios');
    }
};

