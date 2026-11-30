<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_item_editor_logs', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('account', 10);
            $table->string('character_name', 10)->nullable();
            $table->string('operation', 20); // add | edit | delete
            $table->integer('slot')->nullable();
            $table->string('old_hex', 64)->nullable();
            $table->string('new_hex', 64)->nullable();
            $table->string('item_label', 150)->nullable();
            $table->string('admin', 50);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['account']);
            $table->index(['operation']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_item_editor_logs');
    }
};
