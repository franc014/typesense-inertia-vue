<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Typesense\Client;

class PromoteBook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'books:promote';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Place a book in the top of the list for promoting it';

    /**
     * Execute the console command.
     */
    public function handle(Client $client)
    {
        $override = [
            'rule' => [
                'query' => 'twilight',
                'match' => 'exact',
            ],
            'includes' => [
                ['id' => '8354', 'position' => 1],
            ],
        ];


        $client->collections['books']->overrides->upsert('promote_twilight_sponsorship', $override);

        $this->info('Book promoted successfully.');
    }
}
