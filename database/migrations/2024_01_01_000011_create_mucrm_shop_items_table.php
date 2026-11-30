<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_shop_items', function (blueprint $table) {
            $table->increments('id');
            $table->string('name', 100);
            $table->string('image')->nullable();
            $table->integer('section')->default(0);
            $table->integer('id_item')->default(0);
            $table->integer('x')->default(1);
            $table->integer('y')->default(1);
            $table->integer('req_strength')->default(0);
            $table->integer('req_dexterity')->default(0);
            $table->integer('req_energy')->default(0);
            $table->integer('req_vitality')->default(0);
            $table->integer('req_leadership')->default(0);
            $table->integer('req_level')->default(0);
            $table->tiny_integer('dw')->default(0);
            $table->tiny_integer('dk')->default(0);
            $table->tiny_integer('fe')->default(0);
            $table->tiny_integer('mg')->default(0);
            $table->tiny_integer('dl')->default(0);
            $table->tiny_integer('su')->default(0);
            $table->tiny_integer('rf')->default(0);
            $table->integer('defense')->default(0);
            $table->integer('attackspeed')->default(0);
            $table->integer('damage_min')->default(0);
            $table->integer('damage_max')->default(0);
            $table->integer('durability')->default(0);
            $table->integer('use_level')->default(0);
            $table->tiny_integer('active_in_market')->default(0);
            $table->tiny_integer('active_in_workshop')->default(0);

            $table->unique(['section', 'id_item']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_shop_items');
    }
};
