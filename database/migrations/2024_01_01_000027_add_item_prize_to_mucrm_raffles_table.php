<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::table('mucrm_raffles', function (blueprint $table) {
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
        });
    }

    public function down(): void
    {
        schema::table('mucrm_raffles', function (blueprint $table) {
            $table->drop_column([
                'item_proto_id',
                'item_level',
                'item_luck',
                'item_skill',
                'item_aditional',
                'item_excellent',
                'item_380_active',
                'item_harmony_opt',
                'item_ancient_opt',
                'socket_1',
                'socket_2',
                'socket_3',
                'socket_4',
                'socket_5',
            ]);
        });
    }
};
