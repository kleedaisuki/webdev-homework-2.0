<?php
/**
 * 用途：公共赛程与赛果按日分组列表片段，显示北京时间、国旗、中文队名、清晰比分与主办球场。
 * 作者：星河工坊
 */

use yii\helpers\Html;

$lastDay = null;
?>
<?php if ($fixtures === []): ?>
    <p class="edition-empty">暂无符合条件的比赛。</p>
<?php endif; ?>
<?php foreach ($fixtures as $fixture): ?>
    <?php $date = $fixture->kickoffAtBeijing(); $day = $date->format('Y-m-d'); ?>
    <?php if ($day !== $lastDay): ?>
        <?php if ($lastDay !== null): ?></ul><?php endif; ?>
        <h3 class="edition-date"><time datetime="<?= $day ?>"><span class="in-num"><?= $date->format('m.d') ?></span> <span>北京时间</span></time></h3>
        <ul class="edition-fixtures">
        <?php $lastDay = $day; ?>
    <?php endif; ?>
    <li>
        <a class="edition-fixture wc-card-main" href="<?= Html::encode(yii\helpers\Url::to(['/world-cup/view', 'id' => $fixture->id])) ?>">
            <span class="edition-fixture-stage">
                <time datetime="<?= $date->format(DATE_ATOM) ?>"><?= $date->format('H:i') ?></time>
                <?= Html::encode($fixture->stageLabel()) ?>
                <?php if ($fixture->group_name): ?> · <?= Html::encode($fixture->group_name) ?> 组<?php endif; ?>
                <small><?= $fixture->isDemo() ? '演示数据' : '官方来源' ?></small>
            </span>
            <span class="edition-fixture-teams">
                <?php foreach ([$fixture->homeTeam, $fixture->awayTeam] as $index => $team): ?>
                    <span class="edition-fixture-team" title="<?= Html::encode($team->name) ?>">
                        <?php if ($team->flagUrl()): ?><?= Html::img('@web' . $team->flagUrl(), ['alt' => '', 'loading' => 'lazy']) ?><?php endif; ?>
                        <?= Html::encode($team->displayName()) ?>
                    </span>
                    <?php if ($index === 0): ?>
                        <span class="edition-fixture-score">
                            <?php if ($fixture->isFinished()): ?>
                                <strong><?= Html::encode($fixture->displayScore()) ?></strong>
                                <?php if ($fixture->decided_by === 'penalties'): ?><small>点球 <?= (int) $fixture->home_penalties ?> : <?= (int) $fixture->away_penalties ?></small>
                                <?php elseif ($fixture->decided_by === 'extra-time'): ?><small>加时</small><?php endif; ?>
                            <?php else: ?><small class="is-scheduled">未开赛</small><?php endif; ?>
                        </span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </span>
            <span class="edition-fixture-venue"><?= Html::encode($fixture->venue->displayCity() . ' · ' . $fixture->venue->displayName()) ?></span>
        </a>
    </li>
<?php endforeach; ?>
<?php if ($lastDay !== null): ?></ul><?php endif; ?>
