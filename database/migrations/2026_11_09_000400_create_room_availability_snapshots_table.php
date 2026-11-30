<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('room_availability_snapshots', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('source', 40)->default('database')->index();
            $table->date('availability_date')->index();
            $table->time('requested_start');
            $table->time('requested_end');
            $table->string('status', 32)->default('unknown')->index();
            $table->string('status_label', 100)->nullable();
            $table->text('note')->nullable();
            $table->json('source_payload')->nullable();
            $table->timestamp('fetched_at')->index();
            $table->timestamps();

            $table->unique(
                ['room_id', 'source', 'availability_date', 'requested_start', 'requested_end'],
                'room_availability_snapshot_scope_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_availability_snapshots');
    }
};
