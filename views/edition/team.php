<?php
/**
 * 用途：单支参赛国家队档案详情页，呈现国旗取景、六格战绩标尺与全届比赛轨迹。
 * 作者：星河工坊
 */

use app\models\Fixture;
use yii\helpers\Html;

$team = $entry['team'];
$record = $entry['record'];
$this->title = $team->displayName();
$stage = Fixture::KNOCKOUT_ROUNDS[$entry['stage']] ?? '小组赛';
?>
<?= $this->render('../shared/_edition-heading', [
    'eyebrow' => 'TEAM DOSSIER · ' . $team->code,
    'title' => $this->title,
    'description' => $team->name . ' · ' . $team->confederationLabel() . ' · 最远轮次：' . $stage,
    'back' => ['返回球队档案', ['edition/teams']],
    'image' => $team->flagUrl(),
    'imageAlt' => $this->title . '国旗',
]) ?>

<section class="edition-section edition-split">
    <div>
        <div class="edition-section-title"><h2>球队简介</h2></div>
        <?php if ($team->summary): ?><p><?= Html::encode($team->summary) ?></p><?php endif; ?>
        <p>最远轮次：<?= Html::encode($stage) ?><?= $team->is_host ? ' · 2026 联合东道主' : '' ?></p>
        <?php if ($entry['group'] !== null): ?>
            <p>
                <span class="in-num"><?= Html::encode($entry['group']) ?></span> 组 · 积分榜第 <span class="in-num"><?= (int) $entry['groupPosition'] ?></span> 名
                <?= Html::a('查看小组积分与对阵 ↗', ['/world-cup/draw', 'view' => 'groups', '#' => 'group-' . $entry['group']], ['class' => 'edition-button edition-button-ghost', 'style' => 'margin-left:10px;']) ?>
            </p>
        <?php endif; ?>
        <?php if ($team->titles_count): ?>
            <p>历史夺冠 <span class="in-num"><?= (int) $team->titles_count ?></span> 次 <?= str_repeat('★', (int) $team->titles_count) ?></p>
        <?php endif; ?>
    </div>
    <div>
        <div class="edition-section-title"><h2>本届战绩标尺</h2><span class="in-num">2026 STATS</span></div>
        <dl class="edition-metrics">
            <?php foreach (['played' => '比赛', 'wins' => '胜', 'draws' => '平', 'losses' => '负', 'goalsFor' => '进球', 'goalsAgainst' => '失球'] as $key => $label): ?>
                <div><dt><?= $label ?></dt><dd class="edition-number"><?= (int) $record[$key] ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<section class="edition-section">
    <div class="edition-section-title">
        <h2>比赛轨迹</h2>
        <span class="in-num"><?= count($entry['fixtures']) ?> FIXTURES</span>
    </div>
    <?= $this->render('../shared/_edition-fixtures', ['fixtures' => $entry['fixtures']]) ?>
</section>
