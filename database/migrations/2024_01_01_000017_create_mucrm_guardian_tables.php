<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_guardian_packages', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->nullable();
            $table->string('imagem')->nullable();
            $table->integer('price')->default(0);
            $table->text('description')->nullable();
            $table->tiny_integer('limited')->default(1)->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('coin_discount')->default(0);
            $table->tiny_integer('active')->default(0)->nullable();
            $table->integer('sold')->default(0);
        });

        schema::create_if_not_exists('mucrm_guardian_package_items', function (blueprint $table) {
            $table->increments('id');
            $table->uuid('package_id');
            $table->string('name')->nullable();
            $table->integer('section')->default(0);
            $table->integer('id_item')->default(0);
            $table->integer('level')->default(15);
            $table->integer('dur')->default(255);
            $table->integer('skill')->default(0);
            $table->integer('luck')->default(0);
            $table->integer('opt')->default(16);
            $table->integer('exc')->default(0);
            $table->integer('days')->default(0);

            $table->foreign('package_id')->references('id')->on('mucrm_guardian_packages');
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_guardian_package_items');
        schema::drop_if_exists('mucrm_guardian_packages');
    }
};
