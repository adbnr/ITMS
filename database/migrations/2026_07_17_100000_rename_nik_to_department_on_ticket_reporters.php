<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_reporters', function (Blueprint $table) {
            $table->dropIndex(['nik']);
            $table->renameColumn('nik', 'department');
        });

        Schema::table('ticket_reporters', function (Blueprint $table) {
            $table->index('department');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_reporters', function (Blueprint $table) {
            $table->dropIndex(['department']);
            $table->renameColumn('department', 'nik');
        });

        Schema::table('ticket_reporters', function (Blueprint $table) {
            $table->index('nik');
        });
    }
};
