<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('CashShopData', function (blueprint $table) {
            $table->string('AccountID', 10)->primary();
            $table->integer('WCoinC')->default(0);
            $table->integer('WCoinP')->default(0);
            $table->integer('GoblinPoint')->default(0);
        });

        schema::create_if_not_exists('PcPointData', function (blueprint $table) {
            $table->string('AccountID', 10)->primary();
            $table->integer('PcPoint')->nullable();
        });
    }

    public function down(): void
    {
        // Tabelas do jogo: não remove no down.
    }
};
