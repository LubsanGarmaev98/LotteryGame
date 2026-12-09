<?php

declare(strict_types=1);

namespace App\Models;

use App\Events\BeforeLotteryGameUserSaved;
use Database\Factories\LotteryGameMatchUserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

/**
 * App\Models\LotteryGameMatchUser
 *
 * @property int $id
 * @property string $user_id
 * @property int $lottery_game_match_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, LotteryGameMatch> $lotteryGameMatch
 * @property-read int|null $lottery_game_match_count
 * @property-read User|null $user
 * @method static LotteryGameMatchUserFactory factory($count = null, $state = [])
 * @method static Builder|LotteryGameMatchUser query()
 */
class LotteryGameMatchUser extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'lottery_game_match_id',
    ];

    protected $dispatchesEvents = [
        'saving' => BeforeLotteryGameUserSaved::class,
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'user_id');
    }

    public function lotteryGameMatch(): HasMany
    {
        return $this->hasMany(LotteryGameMatch::class, 'lottery_game_match_id');
    }
}
