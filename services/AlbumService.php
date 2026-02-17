<?php
namespace  app\services;

use app\dto\AlbumDetailDto;
use app\dto\PaginatedResponseDto;
use app\mappers\AlbumMapper;
use app\models\Album;



use yii\web\NotFoundHttpException;

final class AlbumService implements ApiServiceInterface
{
    public function __construct(private readonly AlbumMapper $mapper) {}

    public function getList(int $page, int $perPage): PaginatedResponseDto
    {
        $page = max(1, $page);
        $perPage = min(100, max(1, $perPage));
        $offset = ($page - 1) * $perPage;

        $query = Album::find()->select(['id', 'title']);

        $total = (int) $query->count();

        $rows = $query
            ->orderBy(['id' => SORT_ASC])
            ->offset($offset)
            ->limit($perPage)
            ->all();

        $items = [];
        foreach ($rows as $a) {
            $items[] = $this->mapper->toListItem($a)->toArray();
        }

        return new PaginatedResponseDto($items, $page, $perPage, $total);
    }

    public function getDetails(int $id) : AlbumDetailDto
    {
        $album = Album::find()->where(['id' => $id])->with(['user', 'photos'])->one();
        if (!$album) {
            throw new NotFoundHttpException('Album not found');
        }

        return $this->mapper->toDetail($album);
    }
}