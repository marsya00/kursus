<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_bundle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->foreignId('bundle_id')->constrained()->onDelete('cascade');
            $table->decimal('harga_bundle', 12, 2); // harga sesuai program & bundle
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_bundle');
    }
};
