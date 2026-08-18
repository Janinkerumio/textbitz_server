<?php

namespace App\Services\SMSBlast;

use App\Events\BlastRecipientDeliveryStatusUpdate;
use App\Models\Blast;
use App\Models\Recipients;
use Illuminate\Support\Facades\Log;

trait SMSBlastRecipients
{
    public static function processRecipients(Blast $blast): void
    {
        $blast->recipients()->queued()->chunkById(100, function ($recipients) use ($blast) {
            foreach ($recipients as $recipient) {
                static::sendToRecipient($blast, $recipient);
            }
        });
    }

    public static function sendToRecipient(Blast $blast, Recipients $recipient): void
    {
        $result = SMSGateway::sendnowsms($recipient->mobile_num, $recipient->message);

        if ($result['success']) 
        {
            $recipient->update([
                'status' => Recipients::STATUS_SENT,
                'sent_at' => now(),
                'error_message' => null,
            ]);

            $blast->increment('sent_count');
        }
        else
        {
            Log::error('Failed to send blast message', [
                'blast_id' => $blast->id,
                'recipient_id' => $recipient->id,
                'error' => $result['response'],
            ]);

            $recipient->update([
                'status' => Recipients::STATUS_FAILED,
                'error_message' => $result['response'],
            ]);

            $blast->increment('failed_count');
        }
            
        broadcast(new BlastRecipientDeliveryStatusUpdate($blast, $recipient->fresh()));
    }
}
