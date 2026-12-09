<?php

declare(strict_types=1);

namespace App\Models;

use App\Events\AfterUpdatedLotteryGameMatch;
use App\Events\BeforeUpdateLotteryGameMatch;
use Database\Factories\LotteryGameMatchFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * App\Models\LotteryGameMatch
 *
 * @property bool is_finished
 * @property int $id
 * @property int $game_id
 * @property string|null $winner_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $finished_at
 * @property-read LotteryGame $lotteryGame
 * @property-read Collection<int, User> $user
 * @property-read int|null $user_count
 * @method static LotteryGameMatchFactory factory($count = null, $state = [])
 * @method static Builder|LotteryGameMatch query()
 */
class LotteryGameMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'winner_id',
        'is_finished',
        'finished_at',
    ];

    protected $dispatchesEvents = [
        'updating' => BeforeUpdateLotteryGameMatch::class,
        'updated' => AfterUpdatedLotteryGameMatch::class,
    ];

    public function getId(): int
    {
        return $this->id;
    }

    public function getGameId(): int
    {
        return $this->game_id;
    }

    public function getWinnerId(): ?string
    {
        return $this->winner_id;
    }

    public function getIsFinished(): bool
    {
        return $this->is_finished;
    }

    public function lotteryGame(): belongsTo
    {
        return $this->belongsTo(LotteryGame::class);
    }

    public function user(): hasMany
    {
        return $this->hasMany(User::class);
    }
}
