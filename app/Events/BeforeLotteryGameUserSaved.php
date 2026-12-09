<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\LotteryGameMatchUser;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BeforeLotteryGameUserSaved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public LotteryGameMatchUser $lotteryGameMatchUser;

    public function __construct(
        LotteryGameMatchUser $lotteryGameMatchUser
    ) {
        $this->lotteryGameMatchUser = $lotteryGameMatchUser;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): Channel
    {
        return new PrivateChannel('channel-name');
    }
}
