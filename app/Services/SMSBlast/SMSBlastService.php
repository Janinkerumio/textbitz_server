<?php

namespace App\Services\SMSBlast;

use App\Events\BlastDeliveryStatusUpdate;
use App\Models\Blast;

class SMSBlastService extends SMSGateway
{
    use SMSBlastRecipients;

    public static function finalizeBlast(Blast $blast): void
    {
        $blast->refresh();

        $status = $blast->failed_count > 0 && $blast->sent_count === 0
            ? Blast::STATUS_FAILED
            : Blast::STATUS_SENT;

        $blast->update([
            'status' => $status,
            'last_sent_at' => now(),
        ]);

        broadcast(new BlastDeliveryStatusUpdate($blast, $status));
    }
}
