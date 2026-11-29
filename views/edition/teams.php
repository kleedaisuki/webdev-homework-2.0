<?php
/**
 * 用途：球队档案总览页，支持按足联、小组、最远轮次与东道主身份筛选 48 支参赛队。
 * 作者：星河工坊
 */

use app\models\Fixture;
use app\models\NationalTeam;
use yii\helpers\Html;

$this->title = '球队档案';
?>
<?= $this->render('../shared/_edition-heading', [
    'eyebrow' => 'SECTION 02 · NATIONAL TEAMS ARCHIVE',
    'title' => $this->title,
    'description' => '按六大足联、A–L 分组、晋级轮次与东道主身份检索全部 48 支 2026 美加墨世界杯参赛国家队。',
    'number' => $total,
    'label' => '参赛国家队',
]) ?>

<form method="get" action="<?= Html::encode(yii\helpers\Url::to(['edition/teams'])) ?>" class="edition-filters">
    <label>足联<?= Html::dropDownList('confederation', $filters['confederation'], ['' => '全部足联'] + NationalTeam::CONFEDERATIONS) ?></label>
    <label>小组<?= Html::dropDownList('group', $filters['group'], ['' => '全部小组'] + array_combine($groups, $groups)) ?></label>
    <label>最远轮次<?= Html::dropDownList('stage', $filters['stage'], ['' => '全部阶段', 'group' => '小组赛'] + Fixture::KNOCKOUT_ROUNDS) ?></label>
    <label class="edition-check"><?= Html::checkbox('host', $filters['host'] === '1', ['value' => '1']) ?> 东道主</label>
    <?= Html::submitButton('筛选球队', ['class' => 'edition-button']) ?>
    <?= Html::a('重置', ['edition/teams'], ['class' => 'edition-reset']) ?>
</form>

<section class="edition-section" aria-labelledby="team-directory">
    <div class="edition-section-title">
        <h2 id="team-directory">参赛球队</h2>
        <span class="in-num"><?= count($teams) ?> / <?= (int) $total ?> TEAMS</span>
    </div>
    <?php if ($teams === []): ?><p class="edition-empty">暂无符合条件的球队。</p><?php endif; ?>
    <ul class="edition-team-grid">
        <?php foreach ($teams as $entry): ?>
            <?php $team = $entry['team']; $rec = $entry['record']; ?>
            <li class="in-reveal">
                <a class="ed-bracket-hover" href="<?= Html::encode(yii\helpers\Url::to(['edition/team', 'code' => $team->code])) ?>">
                    <span class="cb cb-tl" aria-hidden="true"></span>
                    <span class="cb cb-br" aria-hidden="true"></span>
                    <?php if ($team->flagUrl()): ?>
                        <?= Html::img('@web' . $team->flagUrl(), ['alt' => '', 'loading' => 'lazy']) ?>
                    <?php else: ?>
                        <span class="edition-flag-placeholder"><?= Html::encode($team->code) ?></span>
                    <?php endif; ?>
                    <div>
                        <h3><?= Html::encode($team->displayName()) ?></h3>
                        <p class="in-num"><?= Html::encode($team->code . ' · ' . $team->confederationLabel()) ?><?= $entry['group'] !== null ? ' · ' . Html::encode($entry['group']) . ' 组' : '' ?></p>
                        <p class="in-num"><?= (int) $rec['wins'] ?>胜 <?= (int) $rec['draws'] ?>平 <?= (int) $rec['losses'] ?>负 · <?= (int) $rec['goalsFor'] ?> 球</p>
                        <?php if ($team->is_host): ?><small>东道主</small><?php endif; ?>
                        <?php if ($team->titles_count): ?><small><?= str_repeat('★', (int) $team->titles_count) ?></small><?php endif; ?>
                    </div>
                    <span class="edition-arrow" aria-hidden="true">↗</span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
