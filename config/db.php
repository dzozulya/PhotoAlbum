<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => getenv('DB_DSN') ?? 'mysql:host=db;dbname=yii2',
    'username' => getenv('DB_USER') ?? 'yii',
    'password' => getenv('DB_PASS') ?? 'yii',
    'charset' => 'utf8mb4',
];
