<?php

namespace app\models;

use yii\db\ActiveRecord;

class Album extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%album}}';
    }

    public function rules(): array
    {
        return [
            [['user_id', 'title'], 'required'],
            [['user_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getPhotos()
    {
        return $this->hasMany(Photo::class, ['album_id' => 'id']);
    }
}
