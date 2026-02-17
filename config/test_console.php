<?php


$config = require __DIR__ . '/console.php';

// подменяем только db на тестовую
$config['components']['db'] = require __DIR__ . '/test_db.php';

// (опционально) если в console.php зачем-то тянется user — задаём корректно
if (isset($config['components']['user']) && !isset($config['components']['user']['class'])) {
    $config['components']['user']['class'] = yii\web\User::class;
}

// (опционально) отключаем assetManager, если он где-то объявлен
unset($config['components']['assetManager']);

return $config;

