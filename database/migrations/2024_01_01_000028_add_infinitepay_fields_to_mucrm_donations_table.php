<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        if (!schema::has_table('mucrm_donations')) {
            return;
        }

        schema::table('mucrm_donations', function (blueprint $table) {
            if (!schema::has_column('mucrm_donations', 'infinitepay_order_nsu')) {
                $table->string('infinitepay_order_nsu', 80)->nullable();
            }
            if (!schema::has_column('mucrm_donations', 'infinitepay_slug')) {
                $table->string('infinitepay_slug', 120)->nullable();
            }
            if (!schema::has_column('mucrm_donations', 'infinitepay_transaction_nsu')) {
                $table->string('infinitepay_transaction_nsu', 120)->nullable();
            }
            if (!schema::has_column('mucrm_donations', 'infinitepay_receipt_url')) {
                $table->string('infinitepay_receipt_url', 500)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_donations')) {
            return;
        }

        schema::table('mucrm_donations', function (blueprint $table) {
            foreach ([
                'infinitepay_order_nsu',
                'infinitepay_slug',
                'infinitepay_transaction_nsu',
                'infinitepay_receipt_url',
            ] as $column) {
                if (schema::has_column('mucrm_donations', $column)) {
                    $table->drop_column($column);
                }
            }
        });
    }
};
