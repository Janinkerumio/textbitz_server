<?php

namespace App\Jobs;

use App\Events\BlastDeliveryStatusUpdate;
use App\Events\BlastRecipientDeliveryStatusUpdate;
use App\Models\Blast;
use App\Models\Recipients;
use App\Services\SMSBlast\SMSBlastService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendBlastJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Blast $blast)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(SMSBlastService $smsBlastService): void
    {
        if (in_array($this->blast->status, [Blast::STATUS_SENT, Blast::STATUS_CANCELLED], true)) {
            return;
        }

        $this->blast->recipients()->queued()->chunkById(100, function ($recipients) use ($smsBlastService) {
            foreach ($recipients as $recipient) {
                $this->sendToRecipient($smsBlastService, $recipient);
            }
        });

        $this->finalizeBlast();
    }

    protected function sendToRecipient(SMSBlastService $smsBlastService, Recipients $recipient): void
    {
        $message = strtr($this->blast->blast, [
            '{name}' => $recipient->name,
            '{phone_number}' => $recipient->mobile_num,
        ]);

        try {
            $smsBlastService->sendToRecipient($recipient, $message);

            $recipient->update([
                'status' => Recipients::STATUS_SENT,
                'sent_at' => now(),
                'error_message' => null,
            ]);

            $this->blast->increment('sent_count');
        } catch (Throwable $e) {
            Log::error('Failed to send blast message', [
                'blast_id' => $this->blast->id,
                'recipient_id' => $recipient->id,
                'error' => $e->getMessage(),
            ]);

            $recipient->update([
                'status' => Recipients::STATUS_FAILED,
                'error_message' => $e->getMessage(),
            ]);

            $this->blast->increment('failed_count');
        }

        broadcast(new BlastRecipientDeliveryStatusUpdate($this->blast, $recipient->fresh()));
    }

    protected function finalizeBlast(): void
    {
        $this->blast->refresh();

        $status = $this->blast->failed_count > 0 && $this->blast->sent_count === 0
            ? Blast::STATUS_FAILED
            : Blast::STATUS_SENT;

        $this->blast->update([
            'status' => $status,
            'last_sent_at' => now(),
        ]);

        broadcast(new BlastDeliveryStatusUpdate($this->blast, $status));
    }
}
