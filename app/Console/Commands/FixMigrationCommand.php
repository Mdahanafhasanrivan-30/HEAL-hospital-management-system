<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FixMigrationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:migration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix medical histories migration tracking';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $migrationFile = '2025_09_06_130945_create_medical_histories_table';
        
        // Check if the table exists
        if (Schema::hasTable('medical_histories')) {
            $this->info('medical_histories table exists.');
            
            // Check if migration record exists
            $exists = DB::table('migrations')
                ->where('migration', $migrationFile)
                ->exists();
                
            if (!$exists) {
                // Add the migration record
                DB::table('migrations')->insert([
                    'migration' => $migrationFile,
                    'batch' => DB::table('migrations')->max('batch') + 1
                ]);
                $this->info('Migration record added successfully.');
            } else {
                $this->info('Migration record already exists.');
            }
            
            // Verify table structure
            $columns = Schema::getColumnListing('medical_histories');
            $this->info('Table columns: ' . implode(', ', $columns));
            
            // Check if patient_id column exists
            if (in_array('patient_id', $columns)) {
                $this->info('patient_id column exists - table structure is correct.');
            } else {
                $this->error('patient_id column missing - table structure needs to be fixed.');
            }
        } else {
            $this->error('medical_histories table does not exist. Run: php artisan migrate');
        }
        
        return Command::SUCCESS;
    }
}
