<?php

namespace App\Modules\LotteryGame\Repositories;

use App\Common\DTO\PaginateDTO;
use App\Modules\LotteryGame\Models\LotteryGame;
use Illuminate\Pagination\LengthAwarePaginator;

class LotteryGameRepository implements LotteryGameRepositoryInterface
{

    public function getWithPagination(PaginateDTO $paginateDTO): LengthAwarePaginator
    {
        return LotteryGame::query()
            ->with('getMatches')
            ->paginate($paginateDTO->getQueryForPaginate());
    }
}
