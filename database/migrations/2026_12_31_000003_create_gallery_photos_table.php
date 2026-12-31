<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_photos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('client_gallery_id')->constrained('client_galleries')->cascadeOnDelete();
            $table->string('nama_file', 255);
            $table->string('drive_file_id', 120)->nullable();
            $table->string('thumbnail_url', 500)->nullable();
            $table->string('local_path', 500)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_selected')->default(false);
            $table->string('catatan_edit', 500)->nullable();
            $table->timestamp('selected_at')->nullable();
            $table->timestamps();

            $table->index(['client_gallery_id', 'is_selected']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_photos');
    }
};
