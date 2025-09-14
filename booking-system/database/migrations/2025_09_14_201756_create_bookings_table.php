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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('guest_name');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->timestamps();

            $table->index(['room_id', 'start_at']);
            $table->index(['room_id', 'end_at']);
        });

        // SQLite trigger to prevent overlapping bookings in the same room
        \Illuminate\Support\Facades\DB::unprepared(<<<'SQL'
CREATE TRIGGER IF NOT EXISTS bookings_no_overlap_insert
BEFORE INSERT ON bookings
FOR EACH ROW BEGIN
    SELECT CASE
        WHEN EXISTS (
            SELECT 1 FROM bookings
            WHERE room_id = NEW.room_id
              AND NEW.start_at < end_at
              AND NEW.end_at > start_at
        ) THEN RAISE(ABORT, 'Booking overlaps existing booking')
    END;
END;
SQL);

        \Illuminate\Support\Facades\DB::unprepared(<<<'SQL'
CREATE TRIGGER IF NOT EXISTS bookings_no_overlap_update
BEFORE UPDATE ON bookings
FOR EACH ROW BEGIN
    SELECT CASE
        WHEN EXISTS (
            SELECT 1 FROM bookings
            WHERE room_id = NEW.room_id
              AND id != NEW.id
              AND NEW.start_at < end_at
              AND NEW.end_at > start_at
        ) THEN RAISE(ABORT, 'Booking overlaps existing booking')
    END;
END;
SQL);

        // Ensure start_at < end_at always
        \Illuminate\Support\Facades\DB::unprepared(<<<'SQL'
CREATE TRIGGER IF NOT EXISTS bookings_start_before_end_insert
BEFORE INSERT ON bookings
FOR EACH ROW BEGIN
    SELECT CASE
        WHEN NEW.end_at <= NEW.start_at THEN RAISE(ABORT, 'end_at must be after start_at')
    END;
END;
SQL);

        \Illuminate\Support\Facades\DB::unprepared(<<<'SQL'
CREATE TRIGGER IF NOT EXISTS bookings_start_before_end_update
BEFORE UPDATE ON bookings
FOR EACH ROW BEGIN
    SELECT CASE
        WHEN NEW.end_at <= NEW.start_at THEN RAISE(ABORT, 'end_at must be after start_at')
    END;
END;
SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop triggers first (SQLite)
        \Illuminate\Support\Facades\DB::unprepared('DROP TRIGGER IF EXISTS bookings_no_overlap_insert;');
        \Illuminate\Support\Facades\DB::unprepared('DROP TRIGGER IF EXISTS bookings_no_overlap_update;');
        \Illuminate\Support\Facades\DB::unprepared('DROP TRIGGER IF EXISTS bookings_start_before_end_insert;');
        \Illuminate\Support\Facades\DB::unprepared('DROP TRIGGER IF EXISTS bookings_start_before_end_update;');
        Schema::dropIfExists('bookings');
    }
};
