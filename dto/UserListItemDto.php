<?php


namespace app\dto;

final class UserListItemDto
{
    public function __construct(
        public int $id,
        public string $firstName,
        public string $lastName,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
        ];
    }
}