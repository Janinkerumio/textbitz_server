<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Blast;
use App\Models\Recipients;

class BlastRecipientDeliveryStatusUpdate implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public Blast $blast,
        public Recipients $recipient,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [new PrivateChannel("user.{$this->blast->user_id}")];
    }

    public function broadcastAs(): string
    {
        return 'BlastRecipientDeliveryStatusUpdate';
    }

    public function broadcastWith(): array
    {
        return [
            'uuid' => $this->blast->uuid,
            'recipient' => [
                'id' => $this->recipient->id,
                'mobile_num' => $this->recipient->mobile_num,
                'status' => $this->recipient->status,
                'sent_at' => $this->recipient?->sent_at ? $this->recipient->sent_at->toIso8601String() : null,
                'error_message' => $this->recipient->error_message ?? null,
            ],
        ];
    }
}
