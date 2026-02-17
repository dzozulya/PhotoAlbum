<?php

namespace app\controllers;

use app\models\Album;
use app\services\AlbumService;
use yii\filters\ContentNegotiator;

use yii\rest\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class AlbumController extends Controller
{
    public $modelClass = Album::class;

    public function __construct($id, $module, private readonly AlbumService $service, $config = [])
    {
        parent::__construct($id, $module, $config);
    }
    public function actions(): array
    {
        $actions = parent::actions();
        unset($actions['index'], $actions['view']); // полностью заменяем
        return $actions;
    }


    public function actionIndex(): array
    {
        \Yii::$app->response->format = Response::FORMAT_JSON;
        $page = (int) \Yii::$app->request->get('page', 1);
        $perPage = (int) \Yii::$app->request->get('per-page', 10);

        return $this->service->getList($page, $perPage)->toArray();
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionView($id): array
    {
        \Yii::$app->response->format = Response::FORMAT_JSON;
        return $this->service->getDetails((int)$id)->toArray();
    }
}