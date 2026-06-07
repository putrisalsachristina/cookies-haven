<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('reviews')) {
            $driver = DB::getDriverName();

            if ($driver === 'sqlite') {
                // SQLite doesn't support MODIFY, so we need to recreate the table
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
            } else {
                DB::statement("ALTER TABLE `reviews` MODIFY `rating` ENUM('perfect','mantap','menarik','bagus','biasa') NOT NULL");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('reviews')) {
            $driver = DB::getDriverName();

            if ($driver === 'sqlite') {
                // SQLite doesn't support MODIFY, so we need to recreate the table
                DB::statement('PRAGMA foreign_keys = OFF');

                DB::statement(<<<'SQL'
CREATE TABLE reviews_temp (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NULL,
    name TEXT NULL,
    rating TEXT CHECK(rating IN ('perfect','mantap','menarik','bagus')) NOT NULL,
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
            } else {
                DB::statement("ALTER TABLE `reviews` MODIFY `rating` ENUM('perfect','mantap','menarik','bagus') NOT NULL");
            }
        }
    }
};
