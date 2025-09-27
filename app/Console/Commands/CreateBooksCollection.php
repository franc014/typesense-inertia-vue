<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Typesense\Client;

class CreateBooksCollection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'books:create-collection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a Typesense collection for books';

    /**
     * Execute the console command.
     */
    public function handle(Client $client)
    {
        $bookSchema = [
        'name' => 'books',
        'fields' => [
           [
               'name' => 'title',
               'type' => 'string',
           ],
           [
               'name' => 'authors',
               'type' => 'string[]',
               'facet' => true,
           ],
           [
               'name' => 'publication_year',
               'type' => 'int32',
           ],
           [
               'name' => 'ratings_count',
               'type' => 'int32',
           ],
           [
               'name' => 'average_rating',
               'type' => 'float',
           ],
        ],
        'default_sorting_field' => 'ratings_count',
    ];

        $client->collections['books']->delete();
        $client->collections->create($bookSchema);

        $this->info('Books collection created successfully.');
    }
}
