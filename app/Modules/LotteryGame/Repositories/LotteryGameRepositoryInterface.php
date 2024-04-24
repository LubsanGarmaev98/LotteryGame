<?php

namespace App\Modules\LotteryGame\Repositories;

use App\Common\DTO\PaginateDTO;
use Illuminate\Pagination\LengthAwarePaginator;

interface LotteryGameRepositoryInterface
{
    public function getWithPagination(PaginateDTO $paginateDTO): LengthAwarePaginator;
}
