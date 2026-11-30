<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_auctions', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 150);
            $table->string('image')->nullable();
            $table->string('description', 2000)->nullable();
            $table->integer('coin')->default(0);
            $table->integer('min_bid')->default(1);
            $table->date_time('ends_at');
            $table->string('status', 20)->default('draft');
            $table->string('winner_account', 10)->nullable();
            $table->integer('winning_bid')->nullable();
            $table->date_time('settled_at')->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['status']);
            $table->index(['ends_at']);
        });

        schema::create_if_not_exists('mucrm_auction_items', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('auction_id');
            $table->integer('item_proto_id');
            $table->integer('item_level')->default(0)->nullable();
            $table->tiny_integer('item_luck')->default(0)->nullable();
            $table->tiny_integer('item_skill')->default(0)->nullable();
            $table->integer('item_aditional')->default(0)->nullable();
            $table->integer('item_excellent')->default(0)->nullable();
            $table->tiny_integer('item_380_active')->default(0)->nullable();
            $table->integer('item_harmony_opt')->default(0)->nullable();
            $table->tiny_integer('item_ancient_opt')->default(0)->nullable();
            $table->integer('socket_1')->default(255)->nullable();
            $table->integer('socket_2')->default(255)->nullable();
            $table->integer('socket_3')->default(255)->nullable();
            $table->integer('socket_4')->default(255)->nullable();
            $table->integer('socket_5')->default(255)->nullable();
            $table->integer('sort_order')->default(0)->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['auction_id']);
        });

        schema::create_if_not_exists('mucrm_auction_bids', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('auction_id');
            $table->string('account', 10);
            $table->integer('amount');
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['auction_id', 'account']);
            $table->index(['auction_id', 'amount']);
            $table->index(['account']);
        });

        schema::create_if_not_exists('mucrm_auction_bid_logs', function (blueprint $table) {
            $table->increments('id');
            $table->uuid('auction_id');
            $table->string('account', 10);
            $table->integer('amount');
            $table->date_time('created_at')->use_current()->nullable();

            $table->index(['auction_id', 'created_at']);
            $table->index(['account']);
        });

        schema::create_if_not_exists('mucrm_player_prizes', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('account', 10);
            $table->integer('item_proto_id');
            $table->integer('item_level')->default(0)->nullable();
            $table->tiny_integer('item_luck')->default(0)->nullable();
            $table->tiny_integer('item_skill')->default(0)->nullable();
            $table->integer('item_aditional')->default(0)->nullable();
            $table->integer('item_excellent')->default(0)->nullable();
            $table->tiny_integer('item_380_active')->default(0)->nullable();
            $table->integer('item_harmony_opt')->default(0)->nullable();
            $table->tiny_integer('item_ancient_opt')->default(0)->nullable();
            $table->integer('socket_1')->default(255)->nullable();
            $table->integer('socket_2')->default(255)->nullable();
            $table->integer('socket_3')->default(255)->nullable();
            $table->integer('socket_4')->default(255)->nullable();
            $table->integer('socket_5')->default(255)->nullable();
            $table->string('status', 20)->default('pending');
            $table->date_time('received_at')->use_current()->nullable();
            $table->date_time('claimed_at')->nullable();

            $table->index(['account', 'status']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_player_prizes');
        schema::drop_if_exists('mucrm_auction_bid_logs');
        schema::drop_if_exists('mucrm_auction_bids');
        schema::drop_if_exists('mucrm_auction_items');
        schema::drop_if_exists('mucrm_auctions');
    }
};
