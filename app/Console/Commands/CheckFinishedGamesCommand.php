<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\TransactionType;
use App\Models\LotteryGameMatch;
use App\Services\BalanceService;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Throwable;

class CheckFinishedGamesCommand extends Command
{
    protected $signature = 'lottery:check-finished {gameMatchId? : ID конкретной матча для принудительного завершения}';
    protected $description = 'Проверяет завершенные игры, выбирает победителя и начисляет поинты';

    public function __construct(
        private readonly BalanceService $balanceService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $gameMatchId = $this->argument('gameMatchId');

        if ($gameMatchId) {
            $this->info("Запуск принудительной проверки для игры с ID: {$gameMatchId}");

            // Если ID передан, ищем конкретную игру без привязки к дате finished_at
            $games = LotteryGameMatch::query()
                ->where('id', $gameMatchId)
                ->where('is_finished', '=', 'false')
                ->get();

            $this->gamesIsEmpty($games);
        } else {
            $this->info('Старт плановой проверки завершенных игр...');

            // Стандартный режим Cron: ищем игры, у которых подошло время
            $games = LotteryGameMatch::query()
                ->where('finished_at', '<=', Carbon::now())
                ->where('is_finished', '=', 'false')
                ->get();
        }

        $this->gamesIsEmpty($games);

        /** @var array<LotteryGameMatch> $game */
        foreach ($games as $game) {
            DB::beginTransaction();
            try {
                // Выбираем случайного участника лотереи
                $winnerTicket = LotteryGameMatch::query()
                    ->where('lottery_game_id', $game->getId())
                    ->inRandomOrder()
                    ->first();

                if (!$winnerTicket) {
                    $game->update([
                        'is_finished' => 'true',
                    ]);
                    DB::commit();
                    $this->warn("Игра {$game->id} закрыта без победителя (нет участников).");
                    continue;
                }

                // Обновляем статус лотереи
                $game->update([
                    'is_finished' => 'true',
                    // Нужно явно принимать UserId сейчас его нету
                    'winner_id' => $winnerTicket->getWinnerId(),
                ]);

                // Начисляем поинты победителю через BalanceService
                $rewardPoints = (string)$game->lotteryGame->getRewardPoint();

                $this->balanceService->deposit(
                    userId: $winnerTicket->getUserId(),
                    amount: $rewardPoints,
                    type: TransactionType::REWARD,
                    reference: $game,
                );

                DB::commit();
                $this->info("Игра {$game->id} успешно завершена. Победитель: {$winnerTicket->user_id}");

            } catch (Throwable $e) {
                DB::rollBack();
                Log::error("Ошибка при закрытии игры {$game->id}: " . $e->getMessage());
                $this->error("Ошибка в игре {$game->id}: {$e->getMessage()}");
            }
        }

        return CommandAlias::SUCCESS;
    }

    private function gamesIsEmpty(Collection $games): void
    {
        if ($games->isEmpty()) {
            $this->info('Нет подходящих игр для завершения.');
        }
    }
}
