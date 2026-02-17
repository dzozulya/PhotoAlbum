<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m260216_115201_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),

            'username' => $this->string(255)->notNull()->unique(),


            'first_name' => $this->string(100)->notNull(),
            'last_name'  => $this->string(100)->notNull(),

            'password_hash' => $this->string()->notNull(),
            'auth_key' => $this->string(32)->notNull(),

            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-user-username',
            '{{%user}}',
            'username'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
