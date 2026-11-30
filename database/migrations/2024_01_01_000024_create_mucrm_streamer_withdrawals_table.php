<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_streamer_withdrawals', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('streamer_id');
            $table->string('account', 10);
            $table->decimal('amount', 12, 2);
            $table->decimal('balance_before', 12, 2)->default(0);
            $table->decimal('balance_after', 12, 2)->default(0);
            $table->string('receipt', 255)->nullable();
            $table->string('note', 255)->nullable();
            $table->string('status', 30)->default('sent');
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index('streamer_id');
            $table->index('account');
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_streamer_withdrawals');
    }
};
