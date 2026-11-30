<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_guide_categories', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('parent_id')->nullable();
            $table->string('name', 100);
            $table->string('slug', 100);
            $table->string('description', 255)->nullable();
            $table->string('icon', 50)->nullable();
            $table->integer('sort_order')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['slug']);
            $table->index(['parent_id']);
            $table->index(['sort_order']);
        });

        schema::create_if_not_exists('mucrm_guide_pages', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('category_id');
            $table->string('title', 150);
            $table->string('slug', 150);
            $table->string('description', 255)->nullable();
            $table->long_text('content');
            $table->string('status', 20)->default('draft'); // draft | published | unpublished
            $table->integer('sort_order')->default(0);
            $table->date_time('published_at')->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['category_id', 'slug']);
            $table->index(['status']);
            $table->index(['sort_order']);
            $table->foreign('category_id')->references('id')->on('mucrm_guide_categories');
        });

        schema::create_if_not_exists('mucrm_guide_redirects', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('old_path', 255);
            $table->string('new_path', 255);
            $table->date_time('created_at')->use_current()->nullable();

            $table->unique(['old_path']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_guide_redirects');
        schema::drop_if_exists('mucrm_guide_pages');
        schema::drop_if_exists('mucrm_guide_categories');
    }
};
