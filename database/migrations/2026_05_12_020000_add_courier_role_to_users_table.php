<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Add the 'courier' option to the `role` enum column.
     */
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE `users` MODIFY `role` ENUM('admin','user','courier') NOT NULL DEFAULT 'user'"
        );
    }

    /**
     * Revert the column back to only 'admin' and 'user'.
     */
    public function down(): void
    {
        DB::statement(
            "ALTER TABLE `users` MODIFY `role` ENUM('admin','user') NOT NULL DEFAULT 'user'"
        );
    }
};
