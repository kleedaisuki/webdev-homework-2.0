<?php
/**
 * 用途：单场比赛详情页（W07），展示大比分记分牌、场馆实景、赛况元数据与官方集锦。
 * 作者：孙锘梵（2410868，成员3）；星河工坊视觉重构
 */

use yii\helpers\Html;
/** @var app\models\Fixture $fixture */

$datetime = $fixture->kickoffAtBeijing();
$isFinished = $fixture->isFinished();
?>
<section class="wc-page">
    <?= $this->render('../shared/_edition-heading', [
        'eyebrow' => 'MATCH REPORT · ' . strtoupper($fixture->stage),
        'title' => $this->title,
        'description' => $fixture->stageLabel() . ($fixture->group_name ? ' · ' . $fixture->group_name . ' 组' : ''),
        'back' => ['返回赛程赛果', ['world-cup/index']],
    ]) ?>

    <p class="wc-badges">
        <?php if ($fixture->isDemo()): ?>
            <span class="wc-badge wc-badge-demo">演示数据</span>
        <?php else: ?>
            <span class="wc-badge wc-badge-official">官方来源</span>
        <?php endif; ?>
        <span class="wc-badge"><?= $isFinished ? '已完赛' : '未开赛' ?></span>
        <?php if ($fixture->decided_by === 'extra-time'): ?>
            <span class="wc-badge">加时赛</span>
        <?php elseif ($fixture->decided_by === 'penalties'): ?>
            <span class="wc-badge">点球大战 <?= (int) $fixture->home_penalties ?> : <?= (int) $fixture->away_penalties ?></span>
        <?php endif; ?>
    </p>

    <div class="wc-scoreboard ed-bracket-hover" role="group" aria-label="比赛比分">
        <span class="cb cb-tl" aria-hidden="true"></span>
        <span class="cb cb-tr" aria-hidden="true"></span>
        <span class="cb cb-bl" aria-hidden="true"></span>
        <span class="cb cb-br" aria-hidden="true"></span>
        <p class="wc-side">
            <?php if ($fixture->homeTeam->flagUrl()): ?><?= Html::img('@web' . $fixture->homeTeam->flagUrl(), ['alt' => '']) ?><?php endif; ?>
            <?= $fixture->isDemo() ? Html::encode($fixture->homeTeam->displayName()) : Html::a(Html::encode($fixture->homeTeam->displayName()), ['/edition/team', 'code' => $fixture->homeTeam->code]) ?>
        </p>
        <p class="wc-big-score <?= $isFinished ? 'is-finished' : 'is-scheduled' ?>">
            <?= Html::encode($fixture->displayScore() ?? '未开赛') ?>
        </p>
        <p class="wc-side">
            <?php if ($fixture->awayTeam->flagUrl()): ?><?= Html::img('@web' . $fixture->awayTeam->flagUrl(), ['alt' => '']) ?><?php endif; ?>
            <?= $fixture->isDemo() ? Html::encode($fixture->awayTeam->displayName()) : Html::a(Html::encode($fixture->awayTeam->displayName()), ['/edition/team', 'code' => $fixture->awayTeam->code]) ?>
        </p>
    </div>

    <div class="<?= !$fixture->isDemo() && $fixture->venue->image_path ? 'in-match-detail-grid' : '' ?>">
        <dl class="wc-facts">
            <?php if ($fixture->decided_by === 'penalties' || $fixture->decided_by === 'extra-time'): ?>
                <div class="wc-fact">
                    <dt><?= $fixture->decided_by === 'penalties' ? '点球大战' : '加时赛' ?></dt>
                    <dd><?= $fixture->decided_by === 'penalties' ? (int) $fixture->home_penalties . ' : ' . (int) $fixture->away_penalties . ' · ' : '' ?><?= Html::encode(($fixture->winner_side === 'home' ? $fixture->homeTeam : $fixture->awayTeam)->displayName()) ?> 胜出</dd>
                </div>
            <?php endif; ?>
            <div class="wc-fact">
                <dt>开球时间</dt>
                <dd><?= Html::encode($datetime->format('Y-m-d H:i')) ?> 北京时间 / UTC+08:00</dd>
            </div>
            <div class="wc-fact">
                <dt>比赛场馆</dt>
                <dd><?= $fixture->isDemo() ? Html::encode($fixture->venue->displayName()) : Html::a(Html::encode($fixture->venue->displayName()), ['/edition/venue', 'id' => $fixture->venue_id]) ?>
                    · <?= Html::encode($fixture->venue->displayCity()) ?></dd>
            </div>
            <div class="wc-fact">
                <dt>数据来源</dt>
                <dd>
                    <?php if ($fixture->isDemo()): ?>
                        课堂演示，非官方比赛及赛果。
                    <?php else: ?>
                        <?php if ($fixture->source_url !== null && $fixture->source_url !== ''): ?>
                            <?= Html::a('FIFA 官方来源 ↗', Html::encode($fixture->source_url), ['rel' => 'noopener noreferrer', 'target' => '_blank']) ?>
                        <?php else: ?>
                            官方来源
                        <?php endif; ?>
                        <?php if ($fixture->source_checked_at !== null && $fixture->source_checked_at !== ''): ?>
                            · 核对于 <?= Html::encode(substr((string) $fixture->source_checked_at, 0, 10)) ?>（UTC）
                        <?php endif; ?>
                    <?php endif; ?>
                </dd>
            </div>
        </dl>

        <?php if (!$fixture->isDemo() && $fixture->venue->image_path): ?>
            <aside class="in-match-venue-card ed-bracket-hover">
                <span class="cb cb-tl" aria-hidden="true"></span>
                <span class="cb cb-br" aria-hidden="true"></span>
                <div class="ed-photo-wrap">
                    <?= Html::img('@web' . $fixture->venue->image_path, ['alt' => $fixture->venue->displayName() . '实景', 'loading' => 'lazy']) ?>
                </div>
                <div class="in-match-venue-cap">
                    <strong><?= Html::encode($fixture->venue->displayName()) ?></strong>
                    <?= Html::a('查看球场档案 ↗', ['/edition/venue', 'id' => $fixture->venue_id]) ?>
                </div>
            </aside>
        <?php endif; ?>
    </div>

    <?php if ($highlights !== []): ?>
        <section class="edition-section edition-match-stories">
            <div class="edition-section-title"><h2>本场精选时刻</h2></div>
            <?php foreach ($highlights as $highlight): ?>
                <article class="edition-split">
                    <div>
                        <h3><?= Html::encode($highlight->title) ?></h3>
                        <p><?= Html::encode($highlight->summary) ?></p>
                        <?= Html::a('FIFA 官方观看 ↗', $highlight->video_url, ['target' => '_blank', 'rel' => 'noopener noreferrer', 'class' => 'edition-button']) ?>
                    </div>
                    <?php if ($highlight->resolvedCoverImage()): ?>
                        <div class="in-hero-frame ed-bracket-hover" style="max-width:none;">
                            <span class="cb cb-tl" aria-hidden="true"></span>
                            <span class="cb cb-br" aria-hidden="true"></span>
                            <div class="ed-photo-wrap"><?= Html::img('@web' . $highlight->resolvedCoverImage(), ['alt' => '', 'loading' => 'lazy']) ?></div>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</section>
