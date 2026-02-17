<?php



namespace app\models;

use Yii;
use yii\base\Exception;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $username
 * @property string $first_name
 * @property string $last_name
 * @property string $password_hash
 * @property string $auth_key
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Album[] $albums
 */
class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName(): string
    {
        return '{{%user}}';
    }

    public function rules(): array
    {
        return [
            [['username', 'first_name', 'last_name', 'password_hash', 'auth_key'], 'required'],
            [['username'], 'string', 'max' => 255],
            [['first_name', 'last_name'], 'string', 'max' => 100],
            [['password_hash'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['created_at', 'updated_at'], 'integer'],
            [['username'], 'unique'],
        ];
    }

    public function behaviors(): array
    {
        // Без TimestampBehavior, чтобы не тянуть лишнее — но можно добавить.
        return [];
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $time = time();
        if ($insert) {
            if (empty($this->auth_key)) {
                $this->auth_key = Yii::$app->security->generateRandomString();
            }
            if (empty($this->created_at)) {
                $this->created_at = $time;
            }
        }
        $this->updated_at = $time;

        return true;
    }

    // -----------------------------
    // Relations
    // -----------------------------
    public function getAlbums()
    {
        return $this->hasMany(Album::class, ['user_id' => 'id']);
    }

    // -----------------------------
    // Password helpers
    // -----------------------------
    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    // -----------------------------
    // IdentityInterface
    // -----------------------------
    public static function findIdentity($id): ?IdentityInterface
    {
        /** @var self|null $user */
        $user = self::findOne((int)$id);
        return $user;
    }

    public static function findIdentityByAccessToken($token, $type = null): ?IdentityInterface
    {
        // В этом тестовом токены не используются
        return null;
    }

    public function getId(): int|string|null
    {
        return $this->id;
    }

    public function getAuthKey(): string
    {
        return (string)$this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->auth_key === $authKey;
    }

    // Утилита для сидера: создать демо-пользователя

    /**
     * @throws Exception
     */
    public static function createDemo(string $username, string $firstName, string $lastName, string $plainPassword): self
    {
        $u = new self();
        $u->username = $username;
        $u->first_name = $firstName;
        $u->last_name = $lastName;
        $u->setPassword($plainPassword);
        $u->generateAuthKey();
        return $u;
    }

    /**
     * @throws Exception
     */
    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }
}
