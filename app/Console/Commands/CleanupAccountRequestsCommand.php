<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\AccountRequest;
use Illuminate\Database\Eloquent\Model;

/*
 * This command will create a notification, which can be picked up by users on brba.nl.
 */

class CleanupAccountRequestsCommand extends BaseCleanup
{
    protected $name = 'cleanup:account_requests';

    protected $signature = 'cleanup:account_requests {days} {--dry-run}';

    protected $description = "Cleanup account_requests that are synced since given days";


    public function getModelClass(): Model
    {
        return new AccountRequest();
    }
}
