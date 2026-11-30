<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_tickets', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('memb___id', 10);
            $table->string('subject', 150);
            $table->string('department', 50);
            $table->string('status', 30)->default('open');
            $table->string('image')->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();
        });

        schema::create_if_not_exists('mucrm_ticket_messages', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('ticket_id');
            $table->string('sender_id', 10);
            $table->string('sender_type', 20);
            $table->long_text('message');
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->foreign('ticket_id')->references('id')->on('mucrm_tickets')->cascade_on_delete();
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_ticket_messages');
        schema::drop_if_exists('mucrm_tickets');
    }
};
