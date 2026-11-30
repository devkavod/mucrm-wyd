<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_finance_categories', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type', 20);
            $table->string('slug', 50);
            $table->string('name', 100);
            $table->tiny_integer('is_system')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();
            $table->unique(['type', 'slug']);
            $table->index(['type']);
        });

        schema::create_if_not_exists('mucrm_finance_entries', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type', 20);
            $table->string('title', 150);
            $table->string('description', 500)->nullable();
            $table->string('category', 50)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('status', 20)->default('paid');
            $table->date('due_date')->nullable();
            $table->date_time('paid_at')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->string('receipt', 255)->nullable();
            $table->string('reference', 100)->nullable();
            $table->string('recurrence', 20)->default('none')->nullable();
            $table->uuid('recurrence_of')->nullable();
            $table->date('next_run_at')->nullable();
            $table->tiny_integer('is_template')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();
            $table->index(['type', 'status']);
            $table->index(['created_at']);
            $table->index(['paid_at']);
            $table->index(['due_date']);
            $table->index(['is_template', 'next_run_at']);
        });

        // Instalações antigas: tabela sem colunas de recorrência.
        if (schema::has_table('mucrm_finance_entries')) {
            if (!schema::has_column('mucrm_finance_entries', 'recurrence')) {
                schema::table('mucrm_finance_entries', function (blueprint $table) {
                    $table->string('recurrence', 20)->default('none')->nullable();
                });
            }

            if (!schema::has_column('mucrm_finance_entries', 'recurrence_of')) {
                schema::table('mucrm_finance_entries', function (blueprint $table) {
                    $table->uuid('recurrence_of')->nullable();
                });
            }

            if (!schema::has_column('mucrm_finance_entries', 'next_run_at')) {
                schema::table('mucrm_finance_entries', function (blueprint $table) {
                    $table->date('next_run_at')->nullable();
                });
            }

            if (!schema::has_column('mucrm_finance_entries', 'is_template')) {
                schema::table('mucrm_finance_entries', function (blueprint $table) {
                    $table->tiny_integer('is_template')->default(0);
                });
            }
        }
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_finance_entries');
        schema::drop_if_exists('mucrm_finance_categories');
    }
};
