<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Typesense\Client;

class RemovePromotes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'books:remove-promotes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove all promotion overrides';

    /**
     * Execute the console command.
     */
    public function handle(Client $client)
    {
        $client->collections['books']->overrides['promote_twilight_sponsorship']->delete();

        $this->info('Promotions removed successfully.');
    }
}
