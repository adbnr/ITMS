<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PurgeDataCommand extends Command
{
    protected $signature = 'purge:data {--force : Skip confirmation prompt}';

    protected $description = 'Purge all transactional data from database, preserving master/config tables';

    /**
     * Tables to NEVER truncate (master data, config, users).
     */
    protected array $excludedTables = [
        // Core
        'users',
        'migrations',

        // Auth & access control (master)
        'roles',
        'permissions',
        'permission_role',
        'role_user',

        // Categories (master)
        'categories',

        // Guide (master)
        'guide_tips',
        'guide_faqs',

        // Documentation (master)
        'documentation_categories',

        // Asset management (master)
        'manufacturers',
        'locations',
        'software',
    ];

    public function handle(): int
    {
        if (! $this->option('force')) {
            if (! $this->confirm('This will DELETE ALL TRANSACTIONAL DATA. Master data (roles, categories, etc.) and users will be preserved. Continue?')) {
                $this->info('Aborted.');

                return self::SUCCESS;
            }
        }

        $this->info('Starting data purge (transactional data only)...');
        $this->newLine();

        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Get all tables from the database
        $databaseName = DB::getDatabaseName();
        $tables = DB::select('SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ?', [$databaseName]);

        $tableNames = array_map(fn ($table) => $table->TABLE_NAME, $tables);

        $truncatedCount = 0;

        foreach ($tableNames as $tableName) {
            if (in_array($tableName, $this->excludedTables)) {
                $this->line("  SKIP  <info>{$tableName}</info>");

                continue;
            }

            DB::table($tableName)->truncate();
            $this->line("  PURGE <comment>{$tableName}</comment>");
            $truncatedCount++;
        }

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->newLine();
        $this->info("Done! Truncated {$truncatedCount} transactional tables.");
        $this->info('Preserved: '.implode(', ', $this->excludedTables));

        return self::SUCCESS;
    }
}
