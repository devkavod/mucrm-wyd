<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_raffles', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->integer('winners_count')->default(1);
            $table->string('prize_type', 20); // coin | vip
            $table->integer('coin_id')->nullable();
            $table->integer('prize_amount')->default(0); // moedas ou dias VIP
            $table->integer('vip_type')->nullable();
            $table->integer('min_online')->default(1);
            $table->date_time('scheduled_at')->nullable();
            $table->string('status', 20)->default('pending'); // pending | completed
            $table->integer('participants_count')->default(0)->nullable();
            $table->date_time('executed_at')->nullable();
            $table->string('executed_by', 50)->nullable();
            $table->text('error_message')->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['status']);
            $table->index(['scheduled_at']);
        });

        schema::create_if_not_exists('mucrm_raffle_participants', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('raffle_id');
            $table->string('account', 10);
            $table->string('character_name', 10)->nullable();
            $table->string('server_name', 50)->nullable();
            $table->date_time('created_at')->use_current()->nullable();

            $table->index(['raffle_id']);
            $table->index(['account']);
        });

        schema::create_if_not_exists('mucrm_raffle_winners', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('raffle_id');
            $table->string('account', 10);
            $table->string('character_name', 10)->nullable();
            $table->string('server_name', 50)->nullable();
            $table->string('prize_type', 20);
            $table->integer('coin_id')->nullable();
            $table->integer('prize_amount')->default(0);
            $table->integer('vip_type')->nullable();
            $table->string('delivery_status', 20)->default('pending'); // pending | delivered | failed
            $table->text('delivery_error')->nullable();
            $table->date_time('delivered_at')->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['raffle_id']);
            $table->index(['account']);
            $table->index(['delivery_status']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_raffle_winners');
        schema::drop_if_exists('mucrm_raffle_participants');
        schema::drop_if_exists('mucrm_raffles');
    }
};
