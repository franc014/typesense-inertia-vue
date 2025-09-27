<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Typesense\Client;

class ImportBooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'books:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import books into Typesense books collection';

    /**
     * Execute the console command.
     */
    public function handle(Client $client)
    {
        $books = file_get_contents(base_path('books.jsonl'));

        $client->collections['books']->documents->import($books);

        $this->info('Books imported successfully.');
    }
}
