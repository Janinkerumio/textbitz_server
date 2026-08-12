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
        return [new PrivateChannel("blast.{$this->blast->id}")];
    }

    public function broadcastAs(): string
    {
        return 'BlastRecipientDeliveryStatusUpdate';
    }

    public function broadcastWith(): array
    {
        return [
            'recipient' => [
                'id' => $this->recipient->id,
                'phone_num' => $this->recipient->phone_num,
                'delivery_status' => $this->recipient->delivery_status,
                'updated_at' => $this->recipient->updated_at->toIso8601String(),
            ],
        ];
    }

    //----------client side
    // Echo.private(`blast.${blastId}`)
    //     .listen('BlastStatusUpdated', (e) => {
    //         // patch overall blast status
    //     })
    //     .listen('BlastRecipientUpdated', (e) => {
    //         // patch just this one recipient row
    //     })
}
