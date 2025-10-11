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
        Schema::create('calon_members', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('no_hp');
            $table->string('pendidikan');
            
            // Relasi ke program & bundle
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('bundle_id')->nullable();

            $table->string('jam_program')->nullable();     
            $table->string('bukti_transfer');
            $table->enum('status', ['diterima','menunggu'])->default('menunggu');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
            $table->foreign('bundle_id')->references('id')->on('bundles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calon_members');
    }
};
