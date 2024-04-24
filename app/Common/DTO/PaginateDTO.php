<?php

namespace App\Common\DTO;

class PaginateDTO
{
    public int $page = 1;

    public int $limit = 10;

    public function getQueryForPaginate(): array
    {
        return [
            'page'      => $this->page,
            'perPage'   => $this->limit,
        ];
    }
}
