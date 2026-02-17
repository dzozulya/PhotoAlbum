<?php

namespace app\commands;

use app\models\User;
use app\models\Album;
use app\models\Photo;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

class SeedController extends Controller
{
    public function actionRun(): int
    {
        $password = $_ENV['SEED_PASSWORD'] ?? null;
        if (!$password) {
            $this->stderr("SEED_PASSWORD is not set in .env\n");
            return ExitCode::CONFIG;
        }

        $db = Yii::$app->db;
        $tx = $db->beginTransaction();

        try {
            Photo::deleteAll();
            Album::deleteAll();
            User::deleteAll(['<>', 'id', 0]); // на случай

            $users = [];
            for ($i = 1; $i <= 10; $i++) {
                $u = new User();
                $u->username = "user_$i";
                $u->first_name = "First_$i";
                $u->last_name = "Last_$i";
                $u->setPassword($password);
                $u->auth_key= Yii::$app->security->generateRandomString();;
                if (!$u->save()) {
                    throw new \RuntimeException('User save error: ' . json_encode($u->errors));
                }
                $users[] = $u;
            }

            $albums = [];
            for ($i = 1; $i <= 100; $i++) {
                $owner = $users[array_rand($users)];
                $a = new Album();
                $a->user_id = $owner->id;
                $a->title = "Album_$i";
                if (!$a->save()) {
                    throw new \RuntimeException('Album save error: ' . json_encode($a->errors));
                }
                $albums[] = $a;
            }

            for ($i = 1; $i <= 1000; $i++) {
                $album = $albums[array_rand($albums)];
                $p = new Photo();
                $p->album_id = $album->id;
                $p->title = "Photo_$i";
                if (!$p->save()) {
                    throw new \RuntimeException('Photo save error: ' . json_encode($p->errors));
                }
            }

            $tx->commit();
            $this->stdout("Seed done: 10 users, 100 albums, 1000 photos\n");
            return ExitCode::OK;
        } catch (\Throwable $e) {
            $tx->rollBack();
            $this->stderr($e->getMessage() . "\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }
}
