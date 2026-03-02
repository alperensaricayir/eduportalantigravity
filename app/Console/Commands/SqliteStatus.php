<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SqliteStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sqlite-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check SQLite Pragmas and connection health for concurrency';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->error('The default database connection is not SQLite.');
            return;
        }

        $this->info('Checking SQLite Pragmas for concurrency...');

        $pragmas = [
            'journal_mode',
            'synchronous',
            'busy_timeout',
            'foreign_keys',
            'temp_store',
            'cache_size',
        ];

        $results = [];

        foreach ($pragmas as $pragma) {
            $value = DB::selectOne("PRAGMA {$pragma}");
            $results[] = [
                'Pragma' => $pragma,
                'Value' => $value->{$pragma} ?? 'Unknown',
            ];
        }

        $this->table(['Pragma', 'Value'], $results);

        $this->info('If journal_mode = wal and busy_timeout >= 5000, your app is optimized for concurrency!');
    }
}
