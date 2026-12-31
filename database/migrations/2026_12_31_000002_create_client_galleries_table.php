<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_galleries', function (Blueprint $table): void {
            $table->id();
            $table->string('token', 40)->unique();
            $table->string('nama_klien');
            $table->string('kampus')->nullable();
            $table->string('no_wa', 30)->nullable();
            $table->date('tanggal_sesi')->nullable();
            $table->foreignId('package_id')->constrained('packages');
            $table->unsignedSmallInteger('kuota_edit');
            $table->unsignedSmallInteger('extra_edit')->default(0);
            $table->string('drive_folder_url', 500)->nullable();
            $table->string('drive_folder_id', 120)->nullable();
            $table->string('access_pin', 20)->nullable();
            $table->string('status', 30)->default('menunggu_pilihan');
            $table->text('catatan_klien')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_galleries');
    }
};
