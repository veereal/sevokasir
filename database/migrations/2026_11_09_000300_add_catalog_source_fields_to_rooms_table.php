<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table): void {
            $table->string('external_source', 40)->nullable()->after('source_url')->index();
            $table->string('external_id', 150)->nullable()->after('external_source');
            $table->timestamp('source_synced_at')->nullable()->after('external_id');
            $table->unique(['external_source', 'external_id'], 'rooms_external_source_id_unique');
        });

        // Nonaktifkan empat contoh katalog lama agar tidak tampil sebagai inventaris.
        DB::table('rooms')->whereIn('slug', [
            'meeting-room-d5',
            'lab-komputer-perpustakaan',
            'laboratorium-komputer-hall-b',
            'post-graduate-lounge-02',
        ])->update(['is_active' => false, 'is_featured' => false]);
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table): void {
            $table->dropUnique('rooms_external_source_id_unique');
            $table->dropIndex(['external_source']);
            $table->dropColumn(['external_source', 'external_id', 'source_synced_at']);
        });
    }
};
