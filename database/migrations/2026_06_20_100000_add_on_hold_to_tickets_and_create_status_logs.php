<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add "On Hold" to status enum
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('Open','In Progress','On Hold','Resolved','Closed') NOT NULL DEFAULT 'Open'");

        // 2. Add on-hold fields
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('on_hold_reason')->nullable()->after('sla_deadline');
            $table->text('on_hold_note')->nullable()->after('on_hold_reason');
            $table->dateTime('on_hold_at')->nullable()->after('on_hold_note');
            $table->unsignedInteger('total_hold_minutes')->default(0)->after('on_hold_at');
        });

        // 3. Create ticket_status_logs table
        Schema::create('ticket_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->string('old_status')->nullable();
            $table->string('new_status');
            $table->string('on_hold_reason')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('changed_at');
            $table->timestamps();

            $table->index(['ticket_id', 'changed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_status_logs');

        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('Open','In Progress','Resolved','Closed') NOT NULL DEFAULT 'Open'");

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['on_hold_reason', 'on_hold_note', 'on_hold_at', 'total_hold_minutes']);
        });
    }
};
