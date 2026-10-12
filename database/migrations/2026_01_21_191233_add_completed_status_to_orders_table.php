<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * The base orders table already defines the full status enum, including
     * 'completed'. Dropping and recreating the table here would destroy all
     * existing orders (and cascade to order items), so this migration is a
     * deliberate no-op.
     */
    public function up(): void
    {
        //
    }

    public function down(): void
    {
        //
    }
};
