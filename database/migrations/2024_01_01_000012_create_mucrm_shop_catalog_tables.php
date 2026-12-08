<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_shop_categories', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 50);
            $table->string('slug', 50)->nullable();
            $table->string('description', 200)->nullable();
            $table->tiny_integer('active')->default(1)->nullable();
            $table->integer('order_view')->default(0)->nullable();
            $table->tiny_integer('repeat_socket')->default(0)->nullable();
            $table->tiny_integer('socket_active')->default(0)->nullable();
            $table->tiny_integer('use_380_active')->default(0)->nullable();
            $table->tiny_integer('harmony_active')->default(0)->nullable();
            $table->tiny_integer('elemental_active')->default(0)->nullable();
            $table->tiny_integer('ancient_active')->default(0)->nullable();
            $table->integer('ancient_mode')->default(1)->nullable();
            $table->integer('coin_discount')->default(0)->nullable();
        });

        schema::create_if_not_exists('mucrm_shop_sub_categories', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 50);
            $table->string('slug', 50)->nullable();
            $table->uuid('category_id');
            $table->tiny_integer('active')->default(1)->nullable();
            $table->integer('order_view')->default(0)->nullable();
            $table->integer('level')->default(15)->nullable();
            $table->tiny_integer('luck')->default(1)->nullable();
            $table->tiny_integer('skill')->default(1)->nullable();
            $table->integer('aditional')->default(28)->nullable();
            $table->integer('excellent_count')->default(6)->nullable();
            $table->integer('max_sockets')->default(5)->nullable();
            $table->integer('tax_excellent')->default(0)->nullable();
            $table->integer('tax_luck')->default(0)->nullable();
            $table->integer('tax_skill')->default(0)->nullable();
            $table->integer('tax_level')->default(0)->nullable();

            $table->foreign('category_id')->references('id')->on('mucrm_shop_categories');
        });

        schema::create_if_not_exists('mucrm_shop_combo_categories', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 50);
            $table->string('slug', 50)->nullable();
            $table->string('description', 200)->nullable();
            $table->tiny_integer('active')->default(1)->nullable();
            $table->integer('coin_discount')->default(0)->nullable();
        });

        schema::create_if_not_exists('mucrm_shop_combo_sub_categories', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 50);
            $table->string('slug', 50)->nullable();
            $table->uuid('category_id');
            $table->tiny_integer('active')->default(1)->nullable();
            $table->integer('order_view')->default(1)->nullable();

            $table->foreign('category_id')->references('id')->on('mucrm_shop_combo_categories');
        });

        schema::create_if_not_exists('mucrm_shop_combo_packages', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('image', 150)->nullable();
            $table->string('name', 50);
            $table->string('slug', 50)->nullable();
            $table->uuid('sub_category_id');
            $table->tiny_integer('active')->default(1)->nullable();
            $table->integer('level')->default(15)->nullable();
            $table->tiny_integer('luck')->default(1)->nullable();
            $table->tiny_integer('skill')->default(1)->nullable();
            $table->integer('aditional')->default(28)->nullable();
            $table->integer('socket_1')->default(255)->nullable();
            $table->integer('socket_2')->default(255)->nullable();
            $table->integer('socket_3')->default(255)->nullable();
            $table->integer('socket_4')->default(255)->nullable();
            $table->integer('socket_5')->default(255)->nullable();
            $table->tiny_integer('item_380_active')->default(0)->nullable();
            $table->integer('harmony_opt')->default(0)->nullable();
            $table->integer('elemental_opt')->default(0)->nullable();
            $table->integer('ancient_opt')->default(0)->nullable();
            $table->integer('price')->default(0);

            $table->foreign('sub_category_id')->references('id')->on('mucrm_shop_combo_sub_categories');
        });

        schema::create_if_not_exists('mucrm_shop_combo_package_items', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('package_id');
            $table->unsigned_integer('item_proto_id'); // mesmo tipo do id de mucrm_shop_items (FK no MySQL)
            $table->integer('quantity')->default(1)->nullable();
            $table->integer('excellent')->default(6)->nullable();

            $table->foreign('package_id')->references('id')->on('mucrm_shop_combo_packages');
            $table->foreign('item_proto_id')->references('id')->on('mucrm_shop_items');
        });

        schema::create_if_not_exists('mucrm_shop_offers', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('sub_category_id');
            $table->unsigned_integer('item_proto_id'); // mesmo tipo do id de mucrm_shop_items (FK no MySQL)
            $table->integer('price')->default(0);
            $table->tiny_integer('active')->default(1)->nullable();

            $table->foreign('sub_category_id')->references('id')->on('mucrm_shop_sub_categories');
            $table->foreign('item_proto_id')->references('id')->on('mucrm_shop_items');
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_shop_offers');
        schema::drop_if_exists('mucrm_shop_combo_package_items');
        schema::drop_if_exists('mucrm_shop_combo_packages');
        schema::drop_if_exists('mucrm_shop_combo_sub_categories');
        schema::drop_if_exists('mucrm_shop_combo_categories');
        schema::drop_if_exists('mucrm_shop_sub_categories');
        schema::drop_if_exists('mucrm_shop_categories');
    }
};
