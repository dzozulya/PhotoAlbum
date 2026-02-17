<?php

namespace app\dto;

final class AlbumListItemDto
{
    public function __construct(
        public int $id,
        public string $title,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
        ];
    }
}