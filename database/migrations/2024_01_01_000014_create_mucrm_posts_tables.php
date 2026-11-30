<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_post_categories', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 50);
            $table->string('color_tag', 8)->default('#333333');
            $table->tiny_integer('active')->default(1)->nullable();
            $table->string('slug', 60)->unique();
            $table->date_time('created_at')->use_current()->nullable();
        });

        schema::create_if_not_exists('mucrm_posts', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('category_id');
            $table->string('title', 150);
            $table->string('slug')->unique();
            $table->string('description', 150)->nullable();
            $table->long_text('content');
            $table->string('image')->nullable();
            $table->integer('view_count')->default(0)->nullable();
            $table->tiny_integer('active')->default(1)->nullable();
            $table->tiny_integer('active_comment')->default(0)->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->foreign('category_id')->references('id')->on('mucrm_post_categories');
        });

        schema::create_if_not_exists('mucrm_post_comments', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('post_id');
            $table->string('memb___id', 10);
            $table->text('comment');
            $table->date_time('created_at')->use_current()->nullable();

            $table->foreign('post_id')->references('id')->on('mucrm_posts');
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_post_comments');
        schema::drop_if_exists('mucrm_posts');
        schema::drop_if_exists('mucrm_post_categories');
    }
};
