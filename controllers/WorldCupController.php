<?php
/**
 * 用途：世界杯赛程与赛果浏览控制器 WorldCupController（W07）。
 * 作者：孙锘梵（2410868，成员3）
 */

namespace app\controllers;

use app\models\Fixture;
use app\models\Highlight;
use app\models\NationalTeam;
use app\models\WorldCupEdition;
use app\models\WorldCupDraw;
use app\models\WorldCupPortal;
use Yii;
use yii\data\Pagination;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * 公开页面：/world-cup/matches 列表与 /world-cup/matches/{id} 详情。
 *
 * 只有已发布（publication_status = published）且属于本期届次的比赛可见；
 * 草稿、其他届次与不存在的比赛统一返回 404，不暴露存在性。
 */
class WorldCupController extends Controller
{
    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => [
            'draw' => ['GET', 'HEAD'],
            'draw-data' => ['GET', 'HEAD'],
        ]]];
    }

    /**
     * 赛程赛果列表，筛选已发布比赛，页码由 Pagination 读取。
     */
    public function actionIndex($status = null, string $stage = '', string $group = '', string $team = '', string $venue = '')
    {
        $status = $status === '' ? null : $status;
        if ($status !== null && !in_array($status, [Fixture::STATUS_SCHEDULED, Fixture::STATUS_FINISHED], true)) {
            throw new BadRequestHttpException('未知的比赛状态筛选，只能是 scheduled 或 finished。');
        }

        $query = WorldCupPortal::matches()
            ->orderBy(['f.kickoff_at' => SORT_ASC, 'f.id' => SORT_ASC]);

        if ($status !== null) {
            $query->andWhere(['f.match_status' => $status]);
        }
        $query->andFilterWhere(['f.stage' => $stage, 'f.group_name' => $group, 'f.venue_id' => $venue]);
        if ($team !== '') {
            $query->andWhere(['or', ['f.home_team_id' => $team], ['f.away_team_id' => $team]]);
        }

        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => Fixture::PAGE_SIZE,
            'pageParam' => 'page',
            'pageSizeParam' => false,
            'validatePage' => true,
        ]);

        $fixtures = $query
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        $this->view->title = '赛程赛果';
        $edition = new WorldCupEdition();
        $teamOptions = [];
        foreach ($edition->teams as $entry) {
            $teamOptions[$entry['team']->id] = $entry['team']->displayName();
        }
        $venueOptions = [];
        foreach ($edition->venues as $entry) {
            $venueOptions[$entry['venue']->id] = $entry['venue']->displayName();
        }

        return $this->render('index', [
            'fixtures' => $fixtures,
            'pagination' => $pagination,
            'filters' => compact('status', 'stage', 'group', 'team', 'venue'),
            'teamOptions' => $teamOptions,
            'venueOptions' => $venueOptions,
        ]);
    }

    public function actionDraw($view, $source = 'official'): string
    {
        if (!in_array($source, ['official', 'demo'], true)) {
            throw new BadRequestHttpException('未知的赛事来源。');
        }
        $data = WorldCupDraw::data();
        $key = $view === 'groups' ? 'groups' : 'knockout';
        $this->view->title = $view === 'groups' ? '小组积分与对阵' : '淘汰赛晋级树';
        $teamCatalog = [];
        if ($view === 'bracket') {
            foreach (NationalTeam::find()->all() as $t) {
                $teamCatalog[$t->code] = [
                    'nameZh' => $t->displayName(),
                    'flag' => $t->flagUrl(),
                    'titles' => (int) $t->titles_count,
                ];
            }
        }
        return $this->render('draw', [
            'viewName' => $view,
            'source' => $source,
            'matches' => $data[$source][$key],
            'hasDemo' => $data['demo'][$key] !== [],
            'standings' => $view === 'groups' && $source === 'official' ? (new WorldCupEdition())->standings : [],
            'teamCatalog' => $teamCatalog,
            'championOnly' => Yii::$app->request->get('path') === 'champion',
        ]);
    }

    public function actionDrawData(): \yii\web\Response
    {
        return $this->asJson(WorldCupDraw::data());
    }

    /**
     * 单场比赛详情；草稿、非本期届次与不存在统一 404。
     *
     * @param int $id 比赛 ID
     */
    public function actionView($id)
    {
        $fixture = WorldCupPortal::matches()
            ->andWhere(['f.id' => (int) $id])
            ->with('tournament')
            ->one();

        if ($fixture === null) {
            throw new NotFoundHttpException('没有找到这场比赛。');
        }

        $this->view->title = $fixture->homeTeam->displayName() . ' 对 ' . $fixture->awayTeam->displayName();

        return $this->render('view', [
            'fixture' => $fixture,
            'highlights' => $fixture->isDemo() ? [] : Highlight::findPublished()->andWhere(['fixture_id' => $fixture->id])->all(),
        ]);
    }
}
