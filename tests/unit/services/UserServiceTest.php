<?php

namespace tests\unit\services;

use app\models\User;
use app\models\Album;
use app\services\UserService;
use app\mappers\UserMapper;
use Codeception\Test\Unit;
use Yii;
use yii\db\Exception;
use yii\web\NotFoundHttpException;

final class UserServiceTest extends Unit
{
    private UserService $service;

    /**
     * @throws Exception
     * @throws \yii\base\Exception
     */
    protected function _before(): void
    {
        // чистим таблицы
        Yii::$app->db->createCommand()->delete('{{%album}}')->execute();
        Yii::$app->db->createCommand()->delete('{{%user}}')->execute();

        // создаём 3 пользователей
        for ($i = 1; $i <= 3; $i++) {
            $u = new User();
            $u->username = 'user_' . $i;
            $u->first_name = 'First' . $i;
            $u->last_name = 'Last' . $i;
            $u->setPassword('secret');
            $u->generateAuthKey();
            $u->save(false);

            // каждому пользователю 2 альбома
            (new Album([
                'user_id' => $u->id,
                'title' => 'Album A' . $i
            ]))->save(false);

            (new Album([
                'user_id' => $u->id,
                'title' => 'Album B' . $i
            ]))->save(false);
        }

        $mapper = new UserMapper();
        $this->service = new UserService($mapper);
    }

    public function testGetListReturnsPaginatedStructure(): void
    {
        $dto = $this->service->getList(1, 2);
        $data = $dto->toArray();

        $this->assertArrayHasKey('items', $data);
        $this->assertArrayHasKey('meta', $data);

        $this->assertCount(2, $data['items']);
        $this->assertSame(['id','first_name','last_name'], array_keys($data['items'][0]));

        $this->assertSame(3, (int)$data['meta']['total']);
        $this->assertSame(1, (int)$data['meta']['page']);
        $this->assertSame(2, (int)$data['meta']['per_page']);
    }

    public function testGetListClampsInvalidPagination(): void
    {
        $dto = $this->service->getList(0, 999); // page < 1, perPage > 100
        $data = $dto->toArray();

        $this->assertSame(1, (int)$data['meta']['page']);
        $this->assertSame(100, (int)$data['meta']['per_page']);
        $this->assertSame(3, (int)$data['meta']['total']);
        $this->assertCount(3, $data['items']);
    }

    public function testGetDetailsReturnsAlbums(): void
    {
        $userId = (int) User::find()->where(['username' => 'user_1'])->select('id')->scalar();

        $dto = $this->service->getDetails($userId);
        $data = $dto->toArray();

        $this->assertSame($userId, (int)$data['id']);
        $this->assertSame('First1', $data['first_name']);
        $this->assertSame('Last1', $data['last_name']);

        $this->assertArrayHasKey('albums', $data);
        $this->assertCount(2, $data['albums']);
        $this->assertArrayHasKey('id', $data['albums'][0]);
        $this->assertArrayHasKey('title', $data['albums'][0]);
    }

    public function testGetDetailsThrowsNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->service->getDetails(999999);
    }
}
