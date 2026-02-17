<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%album}}`.
 */
class m260216_121040_create_album_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%album}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'created_at' => $this->integer()->null(),
            'updated_at' => $this->integer()->null(),
        ]);

        $this->createIndex('idx-album-user_id', '{{%album}}', 'user_id');
        $this->addForeignKey(
            'fk-album-user_id',
            '{{%album}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-album-user_id', '{{%album}}');
        $this->dropTable('{{%album}}');
    }
}
