<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');

            DB::statement(<<<'SQL'
CREATE TABLE reviews_temp (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NULL,
    name TEXT NULL,
    rating TEXT CHECK(rating IN ('perfect','mantap','menarik','bagus','biasa')) NOT NULL,
    comment TEXT NULL,
    created_at TEXT NULL,
    updated_at TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
SQL
            );

            DB::statement('INSERT INTO reviews_temp (id, user_id, name, rating, comment, created_at, updated_at) SELECT id, user_id, name, rating, comment, created_at, updated_at FROM reviews');
            DB::statement('DROP TABLE reviews');
            DB::statement('ALTER TABLE reviews_temp RENAME TO reviews');
            DB::statement('PRAGMA foreign_keys = ON');

            return;
        }

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE reviews MODIFY user_id BIGINT UNSIGNED NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE reviews ALTER COLUMN user_id DROP NOT NULL');
        } elseif ($driver === 'sqlsrv') {
            DB::statement('ALTER TABLE reviews ALTER COLUMN user_id BIGINT NULL');
        }

        Schema::table('reviews', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');

            DB::statement(<<<'SQL'
CREATE TABLE reviews_temp (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name TEXT NULL,
    rating TEXT CHECK(rating IN ('perfect','mantap','menarik','bagus','biasa')) NOT NULL,
    comment TEXT NULL,
    created_at TEXT NULL,
    updated_at TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
SQL
            );

            DB::statement('INSERT INTO reviews_temp (id, user_id, name, rating, comment, created_at, updated_at) SELECT id, COALESCE(user_id, 1), name, rating, comment, created_at, updated_at FROM reviews');
            DB::statement('DROP TABLE reviews');
            DB::statement('ALTER TABLE reviews_temp RENAME TO reviews');
            DB::statement('PRAGMA foreign_keys = ON');

            return;
        }

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE reviews MODIFY user_id BIGINT UNSIGNED NOT NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE reviews ALTER COLUMN user_id SET NOT NULL');
        } elseif ($driver === 'sqlsrv') {
            DB::statement('ALTER TABLE reviews ALTER COLUMN user_id BIGINT NOT NULL');
        }

        Schema::table('reviews', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
