<?php

namespace app\services;



use app\dto\PaginatedResponseDto;

interface ApiServiceInterface
{
    public function getList(int $page, int $perPage): PaginatedResponseDto;

    public function getDetails(int $id);

}