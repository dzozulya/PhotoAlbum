<?php

namespace app\dto;

final class AlbumDetailDto
{
    /** @param array<int, array{id:int,album_id:int,title:string,url:string}> $photos */
    public function __construct(
        public int $id,
        public ?string $firstName,
        public ?string $lastName,
        public array $photos,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'photos' => $this->photos,
        ];
    }
}