<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\Balance;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use Throwable;

class BalanceService
{
    private const string CURRENCY = 'PNT'; // points
    private const string DEFAULT_BALANCE = '0.0000';

    /**
     * Безопасное пополнение баланса пользователя
     *
     * @param string $userId ID пользователя
     * @param string $amount Сумма пополнения (передавать как строку, например '500.0000')
     * @param TransactionType $type Тип операции
     * @param Model|null $reference Связанная сущность
     * @return Transaction
     * @throws Exception
     */
    public function deposit(string $userId, string $amount, TransactionType $type, Model $reference = null): Transaction
    {
        DB::beginTransaction();

        try {
            // Ищем баланс или создаем новый, если это первая операция пользователя
            $balance = Balance::whereUserId($userId)->lockForUpdate()->firstOrCreate(
                [
                    'user_id' => $userId
                ],
                [
                    'amount' => self::DEFAULT_BALANCE,
                    'currency' => self::CURRENCY,
                ],
            );

            $balance->increment('amount', $amount);

            $transaction = Transaction::query()->create([
                'balance_id' => $balance->id,
                'amount' => $amount,
                'type' => $type->value,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
            ]);

            DB::commit();

            return $transaction;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error("Ошибка при пополнении баланса (User: {$userId}): " . $e->getMessage(), [
                'exception' => $e,
                'amount' => $amount,
                'type' => $type,
            ]);

            throw new Exception("Не удалось выполнить пополнение баланса.");
        }
    }

    /**
     * Безопасное списание средств с баланса (с учетом типа decimal 15,4)
     *
     * @param string $userId ID пользователя
     * @param string $amount Сумма списания (передавать как строку, например '150.5000')
     * @param TransactionType $type Тип операции ('withdraw', 'payment' и др.)
     * @param Model|null $reference Связанная сущность (например, модель Order)
     * @return Transaction
     * @throws Exception
     */
    public function withdraw(string $userId, string $amount, TransactionType $type, Model $reference = null): Transaction
    {
        DB::beginTransaction();

        try {
            // Блокируем строку баланса для других параллельных процессов
            $balance = Balance::whereUserId($userId)->lockForUpdate()->firstOrFail();

            if (bccomp($balance->amount, $amount, 4) === -1) {
                throw new Exception("Недостаточно средств на балансе пользователя.");
            }

            $balance->decrement('amount', $amount);

            // Фиксируем транзакцию в журнале операций
            $transaction = Transaction::query()->create([
                'balance_id' => $balance->id,
                'amount' => '-' . $amount,
                'type' => $type->value,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
            ]);

            DB::commit();

            return $transaction;
        } catch (Throwable $e) {
            DB::rollBack();

            // Логируем ошибку для администратора системы
            Log::error("Ошибка при списании баланса (User: {$userId}): " . $e->getMessage(), [
                'exception' => $e,
                'amount' => $amount,
                'type' => $type,
            ]);

            throw new Exception($e->getMessage() ?: "Не удалось выполнить списание средств.");
        }
    }
}
