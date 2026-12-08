<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * agentes.idagente was a signed INT (max 2,147,483,647), but station employee
 * IDs can be 10+ digits (e.g. 9984116568), which made agentes/runpull fail with
 * "Numeric value out of range".
 *
 * Raw ALTER because doctrine/dbal is not installed and ->change() needs it.
 * SQLite (the test connection) stores INTEGER as 64-bit already, so the
 * statement is skipped there rather than rewritten.
 *
 * Dated 2026_11_14 rather than upstream's 2026_11_13_000000: that slot is
 * already the device backups table here, and two migrations may not share a
 * name.
 *
 * @author XMindware
 */
return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `agentes` MODIFY `idagente` BIGINT NOT NULL');
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `agentes` MODIFY `idagente` INT NOT NULL');
        }
    }
};
