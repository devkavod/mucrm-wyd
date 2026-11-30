<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_donation_promotions', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->decimal('min_amount', 10, 2);
            $table->decimal('max_amount', 10, 2);
            $table->decimal('multiplier', 8, 2);
            $table->tiny_integer('active')->default(1);
            $table->integer('sort_order')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['active', 'min_amount', 'max_amount']);
        });

        schema::create_if_not_exists('mucrm_streamer', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('account', 10);
            $table->string('token', 32)->unique();
            $table->decimal('balance', 12, 2)->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique('account');
            $table->index('token');
        });

        if (schema::has_table('MEMB_INFO')) {
            if (!schema::has_column('MEMB_INFO', 'streamer_active')) {
                schema::table('MEMB_INFO', function (blueprint $table) {
                    $table->tiny_integer('streamer_active')->default(0)->nullable();
                });
            }

            if (!schema::has_column('MEMB_INFO', 'streamer_percentage')) {
                schema::table('MEMB_INFO', function (blueprint $table) {
                    $table->decimal('streamer_percentage', 5, 2)->default(0)->nullable();
                });
            }
        }

        if (schema::has_table('mucrm_donations')) {
            if (!schema::has_column('mucrm_donations', 'streamer_token')) {
                schema::table('mucrm_donations', function (blueprint $table) {
                    $table->string('streamer_token', 32)->nullable();
                });
            }

            if (!schema::has_column('mucrm_donations', 'streamer_id')) {
                schema::table('mucrm_donations', function (blueprint $table) {
                    $table->uuid('streamer_id')->nullable()->index();
                });
            }

            if (!schema::has_column('mucrm_donations', 'streamer_percentage')) {
                schema::table('mucrm_donations', function (blueprint $table) {
                    $table->decimal('streamer_percentage', 5, 2)->nullable();
                });
            }

            if (!schema::has_column('mucrm_donations', 'streamer_commission')) {
                schema::table('mucrm_donations', function (blueprint $table) {
                    $table->decimal('streamer_commission', 12, 2)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        if (schema::has_table('mucrm_donations')) {
            foreach (['streamer_token', 'streamer_id', 'streamer_percentage', 'streamer_commission'] as $column) {
                if (schema::has_column('mucrm_donations', $column)) {
                    schema::table('mucrm_donations', function (blueprint $table) use ($column) {
                        $table->drop_column($column);
                    });
                }
            }
        }

        if (schema::has_table('MEMB_INFO')) {
            foreach (['streamer_active', 'streamer_percentage'] as $column) {
                if (schema::has_column('MEMB_INFO', $column)) {
                    schema::table('MEMB_INFO', function (blueprint $table) use ($column) {
                        $table->drop_column($column);
                    });
                }
            }
        }

        schema::drop_if_exists('mucrm_streamer');
        schema::drop_if_exists('mucrm_donation_promotions');
    }
};
