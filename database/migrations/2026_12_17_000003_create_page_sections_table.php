<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            // restrict: section type yang masih dipakai tidak boleh terhapus
            $table->foreignId('section_type_id')->constrained()->restrictOnDelete();
            $table->string('name');                       // nama layer internal
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('schema_version')->default(1);
            $table->json('content')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();

            $table->index(['page_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_sections');
    }
};
