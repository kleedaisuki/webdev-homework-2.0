<?php
/**
 * 用途：赛程赛果列表页，筛选并分页展示已发布比赛。
 * 作者：孙锘梵（2410868，成员3）；星河工坊视觉重构
 */

use app\models\Fixture;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

?>
<?= $this->render('../shared/_edition-heading', [
    'eyebrow' => 'SECTION 01 · FIXTURES & RESULTS',
    'title' => $this->title,
    'description' => '按比赛阶段、小组、球队或球场多维检索。所有开球时间统一换算为北京时间（UTC+08:00）。',
    'number' => $pagination->totalCount,
    'label' => '符合条件的比赛',
]) ?>
<?= $this->render('_match-nav', ['active' => 'list']) ?>
<form class="edition-filters" method="get" action="<?= Html::encode(Url::to(['world-cup/index'])) ?>">
    <label>阶段<?= Html::dropDownList('stage', $filters['stage'], ['' => '全部阶段', 'group' => '小组赛'] + Fixture::KNOCKOUT_ROUNDS) ?></label>
    <label>小组<?= Html::dropDownList('group', $filters['group'], ['' => '全部小组'] + array_combine(range('A', 'L'), range('A', 'L'))) ?></label>
    <label>球队<?= Html::dropDownList('team', $filters['team'], ['' => '全部球队'] + $teamOptions) ?></label>
    <label>球场<?= Html::dropDownList('venue', $filters['venue'], ['' => '全部球场'] + $venueOptions) ?></label>
    <label>状态<?= Html::dropDownList('status', $filters['status'], ['' => '全部状态', Fixture::STATUS_SCHEDULED => '未开赛', Fixture::STATUS_FINISHED => '已完赛']) ?></label>
    <?= Html::submitButton('筛选比赛', ['class' => 'edition-button']) ?>
    <?= Html::a('重置', ['world-cup/index'], ['class' => 'edition-reset']) ?>
</form>

<section class="edition-section">
    <div class="edition-section-title">
        <h2>比赛日程</h2>
        <span class="in-num"><?= (int) $pagination->totalCount ?> MATCHES</span>
    </div>
    <?= $this->render('../shared/_edition-fixtures', ['fixtures' => $fixtures]) ?>
    <?= LinkPager::widget([
        'pagination' => $pagination,
        'options' => ['class' => 'edition-pager'],
        'prevPageLabel' => '上一页',
        'nextPageLabel' => '下一页',
        'maxButtonCount' => 5,
    ]) ?>
</section>
