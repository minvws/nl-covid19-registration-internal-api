<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;

/*
 * This command will create a notification, which can be picked up by users on brba.nl.
 */

abstract class BaseCleanup extends Command
{
    abstract public function getModelClass(): Model;

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $days = strval($this->argument('days'));
        if (! $days) {
            $days = 30;
        }

        $class = $this->getModelClass();
        /** @var Builder $builder */
        $builder = $class::where('synchronised_at', '<', Carbon::now()->subDays($days))
            ->where('synchronised', '=', true)
        ;

        if ($this->option('dry-run')) {
            $this->info("Dry run, no changes will be made");
            $this->info("A total of " . $builder->count() . " records would be deleted");

            return;
        }

        $total = $builder->delete();
        $this->info("Deleted " . $total . " records");
    }
}
