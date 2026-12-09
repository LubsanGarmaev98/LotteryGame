<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\TransactionType;
use App\Events\AfterUpdatedLotteryGameMatch;
use App\Models\LotteryGame;
use App\Models\User;
use App\Services\BalanceService;
use Exception;
use Psr\Log\LoggerInterface;

readonly class RewardPointsWinnerUserLotteryGameMatchListener
{
    public function __construct(
        private BalanceService $balanceService,
        private LoggerInterface $logger,
    ) {
    }

    public function handle(AfterUpdatedLotteryGameMatch $event): void
    {
        $lotteryGame = LotteryGame::query()->find($event->lotteryGameMatch->getGameId());
        $amountPoint = (string)$lotteryGame->getRewardPoint();

        $userId = $event->lotteryGameMatch->getWinnerId();
        if ($userId === null) {
            return;
        }

        $user = User::query()->find($userId);

        try {
            $this->balanceService->deposit(
                userId: $user->getId(),
                amount: $amountPoint,
                type: TransactionType::REWARD,
                reference: $lotteryGame,
            );
        } catch (Exception $e) {
            $this->logger->error($e->getMessage());

            return;
        }
    }
}
