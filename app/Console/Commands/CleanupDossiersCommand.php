<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Dossier;
use Illuminate\Database\Eloquent\Model;

/*
 * This command will create a notification, which can be picked up by users on brba.nl.
 */

class CleanupDossiersCommand extends BaseCleanup
{
    protected $name = 'cleanup:dossiers';

    protected $signature = 'cleanup:dossiers {days} {--dry-run}';

    protected $description = "Cleanup dossiers that are synced since given days";


    public function getModelClass(): Model
    {
        return new Dossier();
    }
}
