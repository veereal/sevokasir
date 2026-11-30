<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->string('activity_title');
            $table->text('activity_description');
            $table->string('applicant_type', 30);
            $table->string('organization')->nullable();
            $table->unsignedSmallInteger('participants');
            $table->string('pic_name');
            $table->string('pic_phone', 30);
            $table->date('booking_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->string('letter_path')->nullable();
            $table->string('proposal_path')->nullable();
            $table->string('status', 24)->default('pending')->index();
            $table->text('admin_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['room_id', 'booking_date', 'status'], 'booking_room_date_status_idx');
            $table->index(['user_id', 'booking_date'], 'booking_user_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
