<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_donation_promotion_items', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('promotion_id');
            $table->integer('item_proto_id');
            $table->integer('quantity')->default(1);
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

            $table->index(['promotion_id']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_donation_promotion_items');
    }
};
