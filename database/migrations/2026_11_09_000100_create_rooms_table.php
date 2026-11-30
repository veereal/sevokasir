<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code', 60)->nullable()->unique();
            $table->string('category', 80)->default('Ruang pertemuan')->index();
            $table->string('building');
            $table->string('location_detail')->nullable();
            $table->string('managing_unit')->nullable();
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->unsignedSmallInteger('minimum_participants')->nullable();
            $table->unsignedSmallInteger('maximum_duration_minutes')->nullable();
            $table->string('operating_hours')->nullable();
            $table->text('description')->nullable();
            $table->json('facilities')->nullable();
            $table->text('booking_policy')->nullable();
            $table->text('general_rules')->nullable();
            $table->unsignedSmallInteger('minimum_notice_hours')->nullable();
            $table->string('source_url', 2048)->nullable();
            $table->boolean('is_bookable')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
