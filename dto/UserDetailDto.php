<?php

namespace app\dto;

final class UserDetailDto
{
    /** @param array<int, array{id:int,user_id:int,title:string}> $albums */
    public function __construct(
        public int $id,
        public string $firstName,
        public string $lastName,
        public array $albums,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'albums' => $this->albums,
        ];
    }
}