<?php
/**
 * 用途：世界杯赛事总览首页、项目分工展示与统一错误页。
 * 作者：Clash727（工程基线）、zhixiu-feng（前台展示）；星河工坊重构扩展
 */

namespace app\controllers;

use app\models\ProjectTeam;
use app\models\WorldCupPortal;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;

class SiteController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['index' => ['GET'], 'project' => ['GET']],
            ],
        ];
    }

    public function actions(): array
    {
        return ['error' => ['class' => ErrorAction::class]];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'tournament' => WorldCupPortal::tournament(),
            'stats' => WorldCupPortal::overviewStats(),
            'podium' => WorldCupPortal::podium(),
            'results' => WorldCupPortal::recentResults(6),
            'highlights' => WorldCupPortal::featuredHighlights(4),
            'venues' => WorldCupPortal::featuredVenues(6),
            'topTeams' => WorldCupPortal::topScoringTeams(6),
            'confederations' => WorldCupPortal::confederationBreakdown(),
            'discussion' => WorldCupPortal::discussion(3),
            'team' => ProjectTeam::findPublic()->with('members')->one(),
        ]);
    }

    public function actionProject(): string
    {
        return $this->render('project', [
            'team' => ProjectTeam::findPublic()->with('members')->one(),
            'portfolio' => require dirname(__DIR__) . '/config/portfolio.php',
        ]);
    }
}
