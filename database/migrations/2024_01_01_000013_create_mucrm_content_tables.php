<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_downloads', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 150)->nullable();
            $table->string('description', 150)->nullable();
            $table->string('url', 150)->nullable();
            $table->string('version', 15)->nullable();
            $table->integer('size')->default(0);
            $table->tiny_integer('active')->default(1)->nullable();
            $table->date_time('updated_at')->use_current()->nullable();
        });

        schema::create_if_not_exists('mucrm_packages', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 150);
            $table->string('description', 150)->nullable();
            $table->string('image')->nullable();
            $table->integer('coin_discount')->default(0)->nullable();
            $table->string('type', 50);
            $table->integer('price')->default(0)->nullable();
            $table->integer('quantity_coin')->default(0)->nullable();
            $table->integer('quantity_vip')->default(0)->nullable();
            $table->tiny_integer('active')->default(1)->nullable();
            $table->integer('type_coin')->default(0)->nullable();
            $table->integer('type_vip')->default(0)->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();
        });

        schema::create_if_not_exists('mucrm_roulette_prizes', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 150);
            $table->string('image')->nullable();
            $table->string('type', 50);
            $table->integer('quantity')->default(0)->nullable();
            $table->integer('type_coin')->default(0)->nullable();
            $table->integer('type_vip')->default(0)->nullable();
            $table->decimal('probability', 10, 4)->default(0);
            $table->string('rarity', 20)->default('blue');
            $table->tiny_integer('active')->default(1)->nullable();
            $table->integer('sort_order')->default(0)->nullable();
            $table->integer('item_proto_id')->nullable();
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
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();
        });

        schema::create_if_not_exists('mucrm_roulette_logs', function (blueprint $table) {
            $table->increments('id');
            $table->string('account_id', 10);
            $table->uuid('prize_id');
            $table->string('prize_name', 150);
            $table->string('prize_type', 50);
            $table->integer('cost')->default(0)->nullable();
            $table->date_time('created_at')->use_current()->nullable();
        });

        schema::create_if_not_exists('mucrm_sliders', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('image', 250)->nullable();
            $table->string('description', 150)->nullable();
            $table->string('url', 150)->nullable();
            $table->string('type', 50)->nullable();
            $table->tiny_integer('active')->default(1)->nullable();
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_sliders');
        schema::drop_if_exists('mucrm_roulette_logs');
        schema::drop_if_exists('mucrm_roulette_prizes');
        schema::drop_if_exists('mucrm_packages');
        schema::drop_if_exists('mucrm_downloads');
    }
};
