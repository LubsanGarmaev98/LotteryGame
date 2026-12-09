<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Carbon;

/**
 * App\Models\Transaction
 *
 * @property string $id
 * @property string $balance_id
 * @property string $amount
 * @property string $type
 * @property string|null $reference_type
 * @property string|null $reference_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Balance $balance
 * @method static Builder|Transaction query()
 */
class Transaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'balance_id',
        'amount',
        'type',
        'reference_type',
        'reference_id',
    ];

    protected $casts = [
        'type' => TransactionType::class,
    ];

    public function balance(): BelongsTo
    {
        return $this->belongsTo(Balance::class);
    }
}
