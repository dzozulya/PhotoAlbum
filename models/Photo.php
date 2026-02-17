<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\helpers\Url;

class Photo extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%photo}}';
    }

    public function rules(): array
    {
        return [
            [['album_id', 'title'], 'required'],
            [['album_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }



    public function getAlbum()
    {
        return $this->hasOne(Album::class, ['id' => 'album_id']);
    }

    public function generateUrl(): string
    {
        $images = [
            'images/seed/1.jpg',
            'images/seed/2.jpg',
            'images/seed/3.jpg',
            'images/seed/4.jpg',
            'images/seed/5.jpg',
        ];

        $pick = $images[array_rand($images)];
        return Url::to('@web/' . $pick, true);
    }
}
