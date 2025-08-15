<?php

namespace App\Console\Commands;

use App\Helpers\Import;
use Exception;
use Illuminate\Console\Command;

class ImportCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import categories from excel. Avoids duplication.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {

            Import::categories();
            $this->info('Data imported successfully.');
        } catch(Exception $e) {
            $this->error($e->getMessage());
        }
        
    }
}
