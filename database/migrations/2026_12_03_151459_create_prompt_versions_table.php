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
        Schema::create('prompt_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prompt_template_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->longText('system_prompt')->nullable();
            $table->longText('user_prompt');
            $table->json('variables')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->unique([
                'prompt_template_id',
                'version_number'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prompt_versions');
    }
};
