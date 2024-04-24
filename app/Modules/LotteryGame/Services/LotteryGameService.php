<?php

namespace App\Modules\LotteryGame\Services;

use App\Common\DTO\PaginateDTO;
use App\Modules\LotteryGame\Repositories\LotteryGameRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class LotteryGameService
{
    public function __construct(
        private LotteryGameRepositoryInterface $lotteryGameRepository
    )
    {
    }

    public function getWithPagination(): LengthAwarePaginator
    {
        $paginateDTO = new PaginateDTO();

        return $this->lotteryGameRepository->getWithPagination($paginateDTO);
    }
}
