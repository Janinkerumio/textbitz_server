<?php

namespace App\Jobs;

use App\Models\Blast;
use App\Services\SMSBlast\SMSBlastService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendBlastJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Blast $blast)
    {
        //
    }

    public function handle(): void
    {
        if (in_array($this->blast->status, [Blast::STATUS_SENT, Blast::STATUS_CANCELLED], true)) {
            return;
        }

        SMSBlastService::processRecipients($this->blast);
        SMSBlastService::finalizeBlast($this->blast);
    }
}