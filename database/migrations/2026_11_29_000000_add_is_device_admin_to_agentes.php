<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Whether the agent should be an administrator on the office's terminals.
     *
     * populate() sends Pri from this flag, so re-populating a terminal no
     * longer silently demotes everybody: without it, every roster push wrote
     * Pri=0 and an admin enrolled by hand lost the privilege at the next sync.
     */
    public function up(): void
    {
        Schema::table('agentes', function (Blueprint $table) {
            if (!Schema::hasColumn('agentes', 'is_device_admin')) {
                $table->boolean('is_device_admin')->default(false)->after('fingerprint_data');
            }
        });
    }

    public function down(): void
    {
        Schema::table('agentes', function (Blueprint $table) {
            if (Schema::hasColumn('agentes', 'is_device_admin')) {
                $table->dropColumn('is_device_admin');
            }
        });
    }
};
