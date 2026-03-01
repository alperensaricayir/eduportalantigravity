<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only run this complex rebuild if the connection is SQLite
        if (DB::getDriverName() === 'sqlite') {

            // 1. Create a temporary table with the new constraints
            Schema::create('users_temp', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->enum('role', ['admin', 'editor', 'user'])->default('user');
                $table->rememberToken();
                $table->timestamps();
                // Columns from Phase 11 soft deletes and last login
                $table->timestamp('last_login_at')->nullable();
                $table->softDeletes();
            });

            // 2. Copy data from 'users' to 'users_temp'
            DB::statement('INSERT INTO users_temp (id, name, email, email_verified_at, password, role, remember_token, created_at, updated_at, last_login_at, deleted_at) SELECT id, name, email, email_verified_at, password, role, remember_token, created_at, updated_at, last_login_at, deleted_at FROM users');

            // 3. Drop the old table
            Schema::drop('users');

            // 4. Rename the temporary table to the original name
            Schema::rename('users_temp', 'users');
        } else {
            // For MySQL/PostgreSQL, we typically just alter the column
            /* SQLite doesn't support modifying enums elegantly due to CHECK constraints, 
               but since MySQL is handled by our other migration, we can either do nothing 
               here or just re-run the ENUM update for safety. The previous migration 
               2026_03_01_041247_update_role_enum_in_users_table.php already handles MySQL. */
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::create('users_temp', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->enum('role', ['admin', 'user'])->default('user');
                $table->rememberToken();
                $table->timestamps();
                $table->timestamp('last_login_at')->nullable();
                $table->softDeletes();
            });

            // Note: If reverting, 'editor' roles will cause a violation, so we force them to 'user'
            DB::statement("INSERT INTO users_temp (id, name, email, email_verified_at, password, role, remember_token, created_at, updated_at, last_login_at, deleted_at) SELECT id, name, email, email_verified_at, password, CASE WHEN role = 'editor' THEN 'user' ELSE role END, remember_token, created_at, updated_at, last_login_at, deleted_at FROM users");

            Schema::drop('users');
            Schema::rename('users_temp', 'users');
        }
    }
};
