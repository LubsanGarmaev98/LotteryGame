<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Jobs\SendEmailJob;

class SendQueueListener
{
    public function handle(object $event): void
    {
        SendEmailJob::dispatch($event->user);
    }
}
