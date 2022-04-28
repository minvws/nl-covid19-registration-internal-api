<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/*
 * This command will create a notification, which can be picked up by users on brba.nl.
 */

class SendNotificationCommand extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'notification:send';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:send {email} {message}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Sends a notification to a user";

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $email = $this->argument('email');
        $message = $this->argument('message');

        $user = User::whereEmail($email)->firstOrFail();
        UserNotification::create([
            'message' => $message,
            'user_id' => $user->id,
            'registered_at' => (new \DateTime())->format('Y-m-d\TH:i:sP'),
            'source' => 'console'
        ]);

        Log::info("sending notification to " . $user->id);
    }
}
