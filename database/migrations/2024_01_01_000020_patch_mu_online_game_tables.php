<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration {
    public function up(): void
    {
        if (schema::has_table('Character')) {
            if (!schema::has_column('Character', 'Avatar')) {
                schema::table('Character', function (blueprint $table) {
                    $table->string('Avatar')->default('default.png')->nullable();
                });
            }

            if (!schema::has_column('Character', 'LeaderShip')) {
                schema::table('Character', function (blueprint $table) {
                    $table->integer('LeaderShip')->default(0)->nullable();
                });
            }

            if (!schema::has_column('Character', 'Resets')) {
                schema::table('Character', function (blueprint $table) {
                    $table->integer('Resets')->default(0)->nullable();
                });
            }

            if (!schema::has_column('Character', 'profile_enable')) {
                schema::table('Character', function (blueprint $table) {
                    $table->boolean('profile_enable')->default(1)->nullable();
                });
            }
        }

        if (schema::has_table('GuildMember')) {
            if (!schema::has_column('GuildMember', 'G_Status')) {
                schema::table('GuildMember', function (blueprint $table) {
                    $table->integer('G_Status')->default(0)->nullable();
                });
            }
        }

        if (schema::has_table('MEMB_INFO')) {
            if (!schema::has_column('MEMB_INFO', 'AccountExpireDate')) {
                schema::table('MEMB_INFO', function (blueprint $table) {
                    $table->date_time('AccountExpireDate')->nullable();
                });
            }

            if (!schema::has_column('MEMB_INFO', 'vip')) {
                schema::table('MEMB_INFO', function (blueprint $table) {
                    $table->integer('vip')->default(0)->nullable();
                });
            }

            if (!schema::has_column('MEMB_INFO', 'amount')) {
                schema::table('MEMB_INFO', function (blueprint $table) {
                    $table->integer('amount')->default(0)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
    }
};
