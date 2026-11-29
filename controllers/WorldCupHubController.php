<?php
/**
 * 用途：世界杯专题下的官方集锦与球迷讨论入口。
 * 作者：zhixiu-feng
 */

namespace app\controllers;

use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

class WorldCupHubController extends Controller
{
    public function behaviors()
    {
        return ['verbs' => ['class' => VerbFilter::class,
            'actions' => ['highlights' => ['GET'], 'fans' => ['GET']]]];
    }

    public function actionHighlights(): Response
    {
        return $this->redirect(['/edition/stats', '#' => 'highlights'], 301);
    }

    public function actionFans(): Response
    {
        return $this->redirect(['/guestbook/index'], 301);
    }
}
