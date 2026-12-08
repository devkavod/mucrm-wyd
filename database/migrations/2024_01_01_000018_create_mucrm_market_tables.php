<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_market_characters', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('username', 10);
            $table->string('character_name', 10);
            $table->integer('price')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['character_name']);
            $table->index(['username']);
        });

        schema::create_if_not_exists('mucrm_market_items', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('username', 10)->nullable();
            $table->string('item_hex', 150)->nullable();
            $table->unsigned_integer('item_proto_id'); // mesmo tipo do id de mucrm_shop_items (FK no MySQL)
            $table->integer('price')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->foreign('item_proto_id')->references('id')->on('mucrm_shop_items');
            $table->index(['username', 'item_hex']);
            $table->index(['username']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_market_items');
        schema::drop_if_exists('mucrm_market_characters');
    }
};
