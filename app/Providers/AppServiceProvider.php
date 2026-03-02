<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Enable WAL mode and pragmatic settings for SQLite to improve concurrency capabilities
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA journal_mode=WAL;');
            DB::statement('PRAGMA synchronous=NORMAL;');
            DB::statement('PRAGMA foreign_keys=ON;');
            DB::statement('PRAGMA busy_timeout=5000;');
            DB::statement('PRAGMA temp_store=MEMORY;');
            DB::statement('PRAGMA cache_size=-20000;');
        }
    }
}
