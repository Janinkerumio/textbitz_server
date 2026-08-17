<?php

namespace App\Services\SMSBlast;

use App\Models\Recipients;
use RuntimeException;

trait SMSBlastRecipients
{
    /**
     * Send a single prepared message to a recipient via the SMS provider.
     *
     * @throws RuntimeException when delivery fails
     */
    public function sendToRecipient(Recipients $recipient, string $message): void
    {
        // TODO: integrate the SMS sending service/provider here.
        throw new RuntimeException('SMS sending service is not yet implemented.');
    }
}
