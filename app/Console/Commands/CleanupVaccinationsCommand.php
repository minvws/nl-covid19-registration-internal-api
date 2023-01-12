<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Vaccination;
use Illuminate\Database\Eloquent\Model;

/*
 * This command will create a notification, which can be picked up by users on brba.nl.
 */

class CleanupVaccinationsCommand extends BaseCleanup
{
    protected $name = 'cleanup:vaccinations';

    protected $signature = 'cleanup:vaccinations {days} {--dry-run}';

    protected $description = "Cleanup vaccinations that are synced since given days";


    public function getModelClass(): Model
    {
        return new Vaccination();
    }
}
