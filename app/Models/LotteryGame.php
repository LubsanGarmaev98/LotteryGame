<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\LotteryGameFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * App\Models\LotteryGame
 *
 * @property int $id
 * @property string $name
 * @property int $gamer_count
 * @property int $reward_points
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static LotteryGameFactory factory($count = null, $state = [])
 * @method static Builder|LotteryGame query()
 */
class LotteryGame extends Model
{
    use HasFactory;

    public function getMatches(): hasMany
    {
        $matches = $this->hasMany(LotteryGameMatch::class, 'game_id', 'id');
        return $matches->orderByDesc('start_date')->orderByDesc('start_time');
    }

    public function getRewardPoint(): int
    {
        return $this->reward_points;
    }
}
