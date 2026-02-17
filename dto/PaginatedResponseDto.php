<?php

namespace app\dto;

final class PaginatedResponseDto
{
    /** @param array<int, array<string,mixed>> $items */
    public function __construct(
        public array $items,
        public int $page,
        public int $perPage,
        public int $total,
    ) {}

    public function toArray(): array
    {
        return [
            'items' => $this->items,
            'meta' => [
                'page' => $this->page,
                'per_page' => $this->perPage,
                'total' => $this->total,
                'pages' => (int) max(1, (int) ceil($this->total / max(1, $this->perPage))),
            ],
        ];
    }
}