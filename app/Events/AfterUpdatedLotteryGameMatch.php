<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\LotteryGameMatch;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AfterUpdatedLotteryGameMatch
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public LotteryGameMatch $lotteryGameMatch;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(LotteryGameMatch $lotteryGameMatch)
    {
        $this->lotteryGameMatch = $lotteryGameMatch;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
