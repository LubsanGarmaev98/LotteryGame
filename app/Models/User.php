<?php

declare(strict_types=1);

namespace App\Models;

use App\Events\CreatedUser;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * App\Models\User
 *
 * @property string $id
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string $email
 * @property bool $is_admin
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read LotteryGameMatch|null $lotteryGameMatch
 * @property-read LotteryGameMatchUser|null $lotteryGameMatchUser
 * @method static UserFactory factory($count = null, $state = [])
 * @method static Builder|User query()
 */
class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids;

    protected $attributes = [
        'is_admin' => false
    ];
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'email',
        'is_admin',
        'password',
    ];

    protected $dispatchesEvents = [
        'created' => CreatedUser::class
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getId(): string
    {
        return $this->id;
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    public function isAdmin():bool
    {
        return $this->is_admin;
    }

    public function lotteryGameMatchUser(): BelongsTo
    {
        return $this->belongsTo(LotteryGameMatchUser::class);
    }

    public function lotteryGameMatch(): BelongsTo
    {
        return $this->belongsTo(LotteryGameMatch::class, 'winner_id');
    }
}
