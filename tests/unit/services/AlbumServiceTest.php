<?php

namespace tests\unit\services;

use app\models\User;
use app\models\Album;
use app\models\Photo;
use app\services\AlbumService;
use app\mappers\AlbumMapper;
use Codeception\Test\Unit;
use Yii;
use yii\web\NotFoundHttpException;

final class AlbumServiceTest extends Unit
{
    private AlbumService $service;

    protected function _before(): void
    {
        // чистим таблицы (подстрой имена, если у тебя префиксы отличаются)
        Yii::$app->db->createCommand()->delete('{{%photo}}')->execute();
        Yii::$app->db->createCommand()->delete('{{%album}}')->execute();
        Yii::$app->db->createCommand()->delete('{{%user}}')->execute();

        // создаём пользователя
        $u = new User();
        $u->username = 'user_1';
        $u->first_name = 'John';
        $u->last_name = 'Doe';
        $u->setPassword('secret');
        $u->generateAuthKey();
        $u->save(false);

        // создаём 3 альбома
        $a1 = new Album(['user_id' => $u->id, 'title' => 'Album 1']); $a1->save(false);
        $a2 = new Album(['user_id' => $u->id, 'title' => 'Album 2']); $a2->save(false);
        $a3 = new Album(['user_id' => $u->id, 'title' => 'Album 3']); $a3->save(false);

        // фото для a1
        (new Photo(['album_id' => $a1->id, 'title' => 'P1']))->save(false);
        (new Photo(['album_id' => $a1->id, 'title' => 'P2']))->save(false);

        // реальный mapper (если у твоего AlbumMapper есть зависимости — создай их тут)
        $mapper = new AlbumMapper();
        $this->service = new AlbumService($mapper);
    }

    public function testGetListReturnsPaginatedDtoAndItemsShape(): void
    {
        $dto = $this->service->getList(1, 2);

        // Если в DTO есть toArray — отлично
        $data = method_exists($dto, 'toArray') ? $dto->toArray() : [
            'items' => $dto->items ?? null,
            'meta'  => $dto->meta ?? null,
        ];

        $this->assertArrayHasKey('items', $data);
        $this->assertArrayHasKey('meta', $data);

        $this->assertCount(2, $data['items']);
        $this->assertSame(['id', 'title'], array_keys($data['items'][0]));

        // total = 3, page=1, perPage=2
        $this->assertSame(3, (int)$data['meta']['total']);
        $this->assertSame(1, (int)$data['meta']['page']);
        $this->assertSame(2, (int)$data['meta']['per_page']);
    }

    public function testGetListClampsPageAndPerPage(): void
    {
        // page < 1 -> станет 1, perPage > 100 -> станет 100
        $dto = $this->service->getList(0, 999);

        $data = $dto->toArray();

        $this->assertSame(1, (int)$data['meta']['page']);
        $this->assertSame(100, (int)$data['meta']['per_page']);
        $this->assertSame(3, (int)$data['meta']['total']);
        $this->assertCount(3, $data['items']); // у нас всего 3
    }

    public function testGetDetailsReturnsAlbumOwnerAndPhotos(): void
    {
        $albumId = (int) Album::find()->where(['title' => 'Album 1'])->select('id')->scalar();

        $dto = $this->service->getDetails($albumId);

        // AlbumDetailDto у тебя возвращается как объект
        $data = method_exists($dto, 'toArray') ? $dto->toArray() : (array)$dto;

        $this->assertSame($albumId, (int)$data['id']);
        $this->assertSame('John', (string)$data['first_name']);
        $this->assertSame('Doe', (string)$data['last_name']);

        $this->assertArrayHasKey('photos', $data);
        $this->assertCount(2, $data['photos']);

        // Проверяем форму Photo item (url виртуальный, проверяем что строка)
        $this->assertArrayHasKey('id', $data['photos'][0]);
        $this->assertArrayHasKey('title', $data['photos'][0]);
        $this->assertNotEmpty($data['photos'][0]['url']);
        $this->assertIsString($data['photos'][0]['url']);
    }

    public function testGetDetailsThrowsNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->service->getDetails(999999);
    }
}
