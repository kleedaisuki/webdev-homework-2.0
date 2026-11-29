<?php
/**
 * 用途：提供仅管理员可访问的后台首页，并实时汇总赛事、演示、留言与集锦计数。
 * 作者：Clash727（W05）；星河工坊增强工作台指标
 */

namespace app\controllers;

use app\models\Fixture;
use app\models\GuestMessage;
use app\models\Highlight;
use yii\filters\VerbFilter;

class AdminController extends AdminBaseController
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['index' => ['GET']],
            ],
        ]);
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'officialCount' => (int) Fixture::find()->where(['is_demo' => 0, 'publication_status' => Fixture::PUBLICATION_PUBLISHED])->count(),
            'demoCount' => (int) Fixture::find()->where(['is_demo' => 1])->count(),
            'pendingMessagesCount' => (int) GuestMessage::find()->where(['status' => GuestMessage::STATUS_PENDING])->count(),
            'highlightCount' => (int) Highlight::findPublished()->count(),
        ]);
    }
}
