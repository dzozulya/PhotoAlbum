<?php

namespace app\services;






use app\dto\PaginatedResponseDto;
use app\dto\UserDetailDto;
use app\mappers\UserMapper;
use app\models\User;



use yii\base\Component;
use yii\web\NotFoundHttpException;

final class UserService implements ApiServiceInterface
{
    public function __construct(private UserMapper $mapper) {}

    public function getList(int $page, int $perPage): PaginatedResponseDto
    {
        $page = max(1, $page);
        $perPage = min(100, max(1, $perPage));
        $offset = ($page - 1) * $perPage;

        $query = User::find()->select(['id', 'first_name', 'last_name']);

        $total = (int) $query->count();

        $rows = $query
            ->orderBy(['id' => SORT_ASC])
            ->offset($offset)
            ->limit($perPage)
            ->all();

        $items = [];
        foreach ($rows as $u) {
            $items[] = $this->mapper->toListItem($u)->toArray();
        }

        return new PaginatedResponseDto($items, $page, $perPage, $total);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function getDetails(int $id) : UserDetailDto
    {
        $user = User::find()->where(['id' => $id])->with('albums')->one();
        if (!$user) {
            throw new NotFoundHttpException('User not found');
        }

        return $this->mapper->toDetail($user);
    }

}
