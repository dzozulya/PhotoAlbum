<?php

namespace app\mappers;


use app\dto\UserDetailDto;
use app\dto\UserListItemDto;
use app\models\User;


final class UserMapper
{
    public function toListItem(User $user): UserListItemDto
    {
        return new UserListItemDto(
            (int)$user->id,
            (string)$user->first_name,
            (string)$user->last_name,
        );
    }

    public function toDetail(User $user): UserDetailDto
    {
        $albums = [];
        foreach ($user->albums as $a) {
            $albums[] = [
                'id' => (int)$a->id,
                'user_id' => (int)$a->user_id,
                'title' => (string)$a->title,
            ];
        }

        return new UserDetailDto(
            (int)$user->id,
            (string)$user->first_name,
            (string)$user->last_name,
            $albums
        );
    }
}