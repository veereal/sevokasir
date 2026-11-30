<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('source_sync_runs', function (Blueprint $table): void {
            $table->id();
            $table->string('source', 40)->default('database')->index();
            $table->string('status', 24)->default('running')->index();
            $table->date('requested_date')->nullable()->index();
            $table->time('requested_start')->nullable();
            $table->time('requested_end')->nullable();
            $table->unsignedInteger('rooms_found')->default(0);
            $table->unsignedInteger('snapshots_saved')->default(0);
            $table->string('snapshot_path', 500)->nullable();
            $table->text('message')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('source_sync_runs');
    }
};
