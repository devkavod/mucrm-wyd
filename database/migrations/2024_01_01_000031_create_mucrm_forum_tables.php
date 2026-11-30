<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_forum_roles', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 80);
            $table->string('slug', 80);
            $table->string('badge_label', 40)->nullable();
            $table->string('badge_image', 255)->nullable();
            $table->string('color', 20)->nullable();
            $table->tiny_integer('is_default')->default(0);
            $table->tiny_integer('is_staff')->default(0);
            $table->tiny_integer('perm_edit')->default(0);
            $table->tiny_integer('perm_ban')->default(0);
            $table->tiny_integer('perm_create_topic')->default(0);
            $table->tiny_integer('perm_manage_topic')->default(0);
            $table->tiny_integer('perm_delete_post')->default(0);
            $table->integer('sort_order')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['slug']);
            $table->index(['sort_order']);
        });

        schema::create_if_not_exists('mucrm_forum_members', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('account', 10);
            $table->uuid('role_id');
            $table->string('nickname', 40)->nullable();
            $table->string('avatar_path', 255)->nullable();
            $table->long_text('signature_html')->nullable();
            $table->integer('topics_count')->default(0);
            $table->integer('posts_count')->default(0);
            $table->date_time('banned_until')->nullable();
            $table->string('ban_reason', 255)->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['account']);
            $table->index(['role_id']);
        });

        schema::create_if_not_exists('mucrm_forum_categories', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('parent_id')->nullable();
            $table->string('name', 100);
            $table->string('slug', 100);
            $table->string('description', 255)->nullable();
            $table->string('icon', 50)->nullable();
            $table->integer('sort_order')->default(0);
            $table->tiny_integer('is_active')->default(1);
            $table->tiny_integer('is_system')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['slug']);
            $table->index(['parent_id']);
            $table->index(['sort_order']);
        });

        schema::create_if_not_exists('mucrm_forum_category_permissions', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('category_id');
            $table->uuid('role_id');
            $table->tiny_integer('can_view')->default(1);
            $table->tiny_integer('can_create_topic')->default(0);
            $table->tiny_integer('can_reply')->default(0);
            $table->tiny_integer('can_moderate')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['category_id', 'role_id']);
            $table->index(['category_id']);
            $table->index(['role_id']);
        });

        schema::create_if_not_exists('mucrm_forum_topics', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('category_id');
            $table->string('account', 10);
            $table->string('title', 150);
            $table->string('slug', 160);
            $table->string('label', 30)->nullable();
            $table->tiny_integer('is_pinned')->default(0);
            $table->tiny_integer('is_locked')->default(0);
            $table->string('locked_by', 10)->nullable();
            $table->tiny_integer('staff_locked')->default(0);
            $table->integer('views_count')->default(0);
            $table->integer('replies_count')->default(0);
            $table->date_time('last_post_at')->nullable();
            $table->string('last_post_account', 10)->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['category_id', 'slug']);
            $table->index(['category_id']);
            $table->index(['account']);
            $table->index(['last_post_at']);
        });

        schema::create_if_not_exists('mucrm_forum_posts', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('topic_id');
            $table->string('account', 10);
            $table->long_text('body_html');
            $table->tiny_integer('is_first')->default(0);
            $table->integer('likes_count')->default(0);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['topic_id']);
            $table->index(['account']);
        });

        schema::create_if_not_exists('mucrm_forum_post_likes', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('post_id');
            $table->string('account', 10);
            $table->date_time('created_at')->nullable();

            $table->unique(['post_id', 'account']);
            $table->index(['post_id']);
            $table->index(['account']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_forum_post_likes');
        schema::drop_if_exists('mucrm_forum_posts');
        schema::drop_if_exists('mucrm_forum_topics');
        schema::drop_if_exists('mucrm_forum_category_permissions');
        schema::drop_if_exists('mucrm_forum_categories');
        schema::drop_if_exists('mucrm_forum_members');
        schema::drop_if_exists('mucrm_forum_roles');
    }
};
