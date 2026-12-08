<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_recycle_rules', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsigned_integer('item_proto_id'); // mesmo tipo do id de mucrm_shop_items (FK no MySQL)
            $table->integer('min_level')->default(0);
            $table->tiny_integer('allow_normal')->default(0);
            $table->tiny_integer('allow_excellent')->default(0);
            $table->tiny_integer('allow_ancient')->default(0);
            $table->tiny_integer('allow_harmony')->default(0);
            $table->tiny_integer('allow_socket')->default(0);
            $table->tiny_integer('allow_380')->default(0);
            $table->integer('currency_type')->default(0);
            $table->integer('reward_amount')->default(0);
            $table->tiny_integer('status')->default(1);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->foreign('item_proto_id')->references('id')->on('mucrm_shop_items');
            $table->index(['item_proto_id', 'status']);
        });

        schema::create_if_not_exists('mucrm_recycle_logs', function (blueprint $table) {
            $table->increments('id');
            $table->string('account_id', 10);
            $table->long_text('item_details_json');
            $table->integer('currency');
            $table->integer('total_amount')->default(0);
            $table->date_time('created_at')->use_current()->nullable();

            $table->index(['account_id']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_recycle_logs');
        schema::drop_if_exists('mucrm_recycle_rules');
    }
};
