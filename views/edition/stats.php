<?php
/**
 * 用途：2026 美加墨世界杯全届实时数据看板与全宽电光紫精选时刻画廊。
 *      采用离线 SVG 竖向柱状图、SVG 环形占比图与动态横向条图，零外部运行时依赖。
 * 作者：星河工坊
 */

use app\models\Fixture;
use yii\helpers\Html;

$this->title = '数据看板';
$finished = array_sum(array_column($edition->stages, 'played'));
$goals = array_sum(array_column($edition->stages, 'goals'));
$attack = $defense = array_filter($edition->teams, static fn ($row) => $row['record']['played'] > 0);
usort($attack, static fn ($a, $b) => $b['record']['goalsFor'] <=> $a['record']['goalsFor']);
usort($defense, static fn ($a, $b) => ($a['record']['goalsAgainst'] / $a['record']['played']) <=> ($b['record']['goalsAgainst'] / $b['record']['played']));

$confederations = [];
foreach ($edition->teams as $row) {
    $label = $row['team']->confederationLabel();
    $confederations[$label] ??= ['label' => $label, 'value' => 0, 'teams' => 0];
    $confederations[$label]['teams']++;
    $confederations[$label]['value'] += (int) $row['qualified'];
}
foreach ($confederations as &$row) {
    $row['display'] = $row['value'] . ' / ' . $row['teams'];
}
unset($row);

// SVG 柱状图数据：各阶段场均进球
$stageBars = [];
$maxStageAvg = 0.1;
foreach ($edition->stages as $stageRow) {
    $avg = $stageRow['played'] ? $stageRow['goals'] / $stageRow['played'] : 0;
    if ($avg > $maxStageAvg) {
        $maxStageAvg = $avg;
    }
    $stageBars[] = ['label' => $stageRow['label'], 'avg' => $avg, 'played' => $stageRow['played'], 'goals' => $stageRow['goals']];
}

// SVG 环形图数据：决胜方式占比
$decisionTotal = max($finished, 1);
$decisionColors = ['#38bdf8', '#67e8f9', '#e0f2fe'];
$circumference = 2 * M_PI * 70;
$donutOffset = 0.0;
$donutSlices = [];
foreach (array_values($edition->decisions) as $idx => $count) {
    $labels = array_keys($edition->decisions);
    $len = ($count / $decisionTotal) * $circumference;
    $donutSlices[] = [
        'index' => $idx,
        'label' => $labels[$idx],
        'count' => (int) $count,
        'pct' => $finished ? round($count * 100 / $finished, 1) : 0,
        'color' => $decisionColors[$idx % count($decisionColors)],
        'dash' => round($len, 2) . ' ' . round($circumference, 2),
        'offset' => round(-$donutOffset, 2),
    ];
    $donutOffset += $len;
}
?>
<?= $this->render('../shared/_edition-heading', [
    'eyebrow' => 'SECTION 04 · REALTIME BLUEPRINT ANALYTICS',
    'title' => $this->title,
    'description' => '2026 美加墨全届 104 场官方赛果实时统计：涵盖赛事阶段火力曲线、决胜方式分布、六大足联晋级率、十六球场热度及全部精选时刻。',
    'number' => $goals,
    'label' => '全届官方总进球',
    'kpis' => [
        ['tag' => '01 / OFFICIAL MATCHES', 'value' => $finished, 'desc' => '官方完赛总场次'],
        ['tag' => '02 / GOALS PER MATCH', 'value' => $finished ? number_format($goals / $finished, 2) : '—', 'desc' => '本届场均进球数'],
        ['tag' => '03 / PENALTY SHOOTOUTS', 'value' => $edition->decisions['点球大战'], 'desc' => '淘汰赛点球大战场次'],
        ['tag' => '04 / MAX GOALS IN A MATCH', 'value' => $edition->highestScoring ? ($edition->highestScoring->home_score + $edition->highestScoring->away_score) : '—', 'desc' => $edition->highestScoring ? $edition->highestScoring->homeTeam->displayName() . ' vs ' . $edition->highestScoring->awayTeam->displayName() : ''],
    ],
]) ?>

<nav class="edition-tabs" aria-label="看板内容">
    <?= Html::a('赛事可视化统计', '#overview', ['aria-current' => 'page']) ?>
    <?= Html::a('攻防十强榜单', '#rankings') ?>
    <?= Html::a('精选时刻 (10)', '#highlights') ?>
</nav>

<section class="edition-section" id="overview">
    <div class="edition-section-title">
        <h2>赛事统计与动态图表</h2>
        <span class="in-num">104 MATCHES TELEMETRY</span>
    </div>

    <div class="edition-chart-grid">
        <!-- SVG 1：各阶段场均进球柱状图 -->
        <section class="edition-chart ed-bracket-hover in-reveal">
            <span class="cb cb-tl" aria-hidden="true"></span>
            <span class="cb cb-br" aria-hidden="true"></span>
            <h3>各阶段场均进球曲线</h3>
            <p class="edition-chart-sub">AVG GOALS BY TOURNAMENT STAGE</p>
            <svg class="in-svg-bar" viewBox="0 0 560 250" role="img" aria-label="各阶段场均进球柱状图">
                <line x1="28" y1="30" x2="540" y2="30" stroke="rgba(184,220,255,0.22)" stroke-dasharray="4 4"/>
                <line x1="28" y1="95" x2="540" y2="95" stroke="rgba(184,220,255,0.22)" stroke-dasharray="4 4"/>
                <line x1="28" y1="160" x2="540" y2="160" stroke="rgba(184,220,255,0.22)" stroke-dasharray="4 4"/>
                <line x1="28" y1="205" x2="540" y2="205" stroke="rgba(255,255,255,0.65)" stroke-width="1.5"/>
                <?php
                $countBars = max(count($stageBars), 1);
                $slotW = 500 / $countBars;
                foreach ($stageBars as $idx => $s):
                    $h = max(6, round(($s['avg'] / ($maxStageAvg * 1.15)) * 168));
                    $x = 34 + $idx * $slotW + ($slotW - 36) / 2;
                    $y = 205 - $h;
                    $barColor = $idx % 2 === 0 ? '#38bdf8' : '#7dd3fc';
                ?>
                    <g class="bar-group">
                        <rect class="bar-rect" x="<?= round($x, 1) ?>" y="<?= $y ?>" width="36" height="<?= $h ?>" fill="<?= $barColor ?>"/>
                        <text x="<?= round($x + 18, 1) ?>" y="<?= $y - 7 ?>" text-anchor="middle" fill="#ffffff" font-family="Barlow Condensed, sans-serif" font-size="14" font-weight="800"><?= number_format($s['avg'], 2) ?></text>
                        <text x="<?= round($x + 18, 1) ?>" y="226" text-anchor="middle" fill="#dbe9ff" font-size="11" font-weight="700"><?= Html::encode(mb_substr($s['label'], 0, 4)) ?></text>
                        <text x="<?= round($x + 18, 1) ?>" y="242" text-anchor="middle" fill="rgba(219,233,255,0.72)" font-family="Barlow Condensed, sans-serif" font-size="11"><?= (int) $s['played'] ?>场</text>
                    </g>
                <?php endforeach; ?>
            </svg>
        </section>

        <!-- SVG 2：比赛决胜方式环形图 -->
        <section class="edition-chart ed-bracket-hover in-reveal">
            <span class="cb cb-tl" aria-hidden="true"></span>
            <span class="cb cb-br" aria-hidden="true"></span>
            <h3>比赛决胜方式占比</h3>
            <p class="edition-chart-sub">DECIDED BY · REGULAR / EXTRA TIME / PENALTIES</p>
            <div class="in-donut-layout">
                <div class="in-donut-wrap">
                    <svg viewBox="0 0 196 196" role="img" aria-label="比赛决胜方式环形图">
                        <circle cx="98" cy="98" r="70" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="22"/>
                        <?php foreach ($donutSlices as $slice): ?>
                            <circle
                                class="in-donut-arc"
                                data-donut-index="<?= $slice['index'] ?>"
                                cx="98" cy="98" r="70"
                                fill="none"
                                stroke="<?= $slice['color'] ?>"
                                stroke-width="22"
                                stroke-dasharray="<?= $slice['dash'] ?>"
                                stroke-dashoffset="<?= $slice['offset'] ?>"
                                transform="rotate(-90 98 98)"
                            />
                        <?php endforeach; ?>
                    </svg>
                    <div class="in-donut-center">
                        <strong><?= (int) $finished ?></strong>
                        <span>完赛总场次</span>
                    </div>
                </div>
                <div class="in-donut-legend">
                    <?php foreach ($donutSlices as $slice): ?>
                        <div class="in-donut-item" data-donut-index="<?= $slice['index'] ?>">
                            <span class="in-donut-key">
                                <i class="in-donut-swatch" style="background: <?= $slice['color'] ?>"></i>
                                <?= Html::encode($slice['label']) ?>
                            </span>
                            <span class="in-num"><?= $slice['count'] ?> 场 · <?= $slice['pct'] ?>%</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?= $this->render('_bars', [
            'title' => '足联晋级 32 强 / 参赛队数',
            'subtitle' => 'QUALIFIED TO KNOCKOUT BY CONFEDERATION',
            'rows' => $confederations,
        ]) ?>

        <?= $this->render('_bars', [
            'title' => '十六座主办球场总进球',
            'subtitle' => 'GOALS & MATCHES ACROSS 16 VENUES',
            'rows' => array_map(static fn ($row) => [
                'label' => $row['venue']->displayCity() . ' · ' . $row['venue']->displayName(),
                'value' => $row['goals'],
                'display' => $row['goals'] . ' 球 · ' . count($row['fixtures']) . ' 场',
                'url' => ['/edition/venue', 'id' => $row['venue']->id],
            ], $edition->venues),
        ]) ?>
    </div>
</section>

<section class="edition-section" id="rankings">
    <div class="edition-section-title">
        <h2>攻防十强排行榜</h2>
        <span class="in-num">TOP 10 ATTACK & DEFENSE</span>
    </div>
    <div class="edition-chart-grid">
        <?= $this->render('_bars', [
            'title' => '进攻榜 · 全届总进球',
            'subtitle' => 'TOP 10 SCORING TEAMS',
            'rows' => array_map(static fn ($row) => [
                'label' => $row['team']->displayName(),
                'flag' => $row['team']->flagUrl(),
                'value' => $row['record']['goalsFor'],
                'display' => $row['record']['goalsFor'] . ' 球',
                'url' => ['/edition/team', 'code' => $row['team']->code],
            ], array_slice($attack, 0, 10)),
        ]) ?>
        <?= $this->render('_bars', [
            'title' => '防守榜 · 场均失球最低',
            'subtitle' => 'TOP 10 DEFENSIVE TEAMS (CONCEDED / MATCH)',
            'rows' => array_map(static fn ($row) => [
                'label' => $row['team']->displayName(),
                'flag' => $row['team']->flagUrl(),
                'value' => $row['record']['goalsAgainst'] / $row['record']['played'],
                'display' => number_format($row['record']['goalsAgainst'] / $row['record']['played'], 2),
                'url' => ['/edition/team', 'code' => $row['team']->code],
            ], array_slice($defense, 0, 10)),
        ]) ?>
    </div>
</section>

<section class="edition-section edition-highlights" id="highlights">
    <div class="edition-section-title">
        <h2>2026 经典时刻与官方集锦</h2>
        <span class="in-num"><?= count($highlights) ?> CURATED MOMENTS</span>
    </div>
    <?php if ($highlights === []): ?><p class="edition-empty">暂无精选时刻。</p><?php endif; ?>
    <div class="edition-gallery">
        <?php foreach ($highlights as $item): $cover = $item->resolvedCoverImage(); ?>
            <article class="ed-bracket-hover in-reveal">
                <span class="cb cb-tl" aria-hidden="true"></span>
                <span class="cb cb-br" aria-hidden="true"></span>
                <?php if ($cover): ?>
                    <div class="edition-photo ed-photo-wrap">
                        <?= Html::img('@web' . $cover, ['alt' => '', 'loading' => 'lazy']) ?>
                        <span class="in-photo-badge"><?= Html::encode($item->tag) ?></span>
                    </div>
                <?php endif; ?>
                <h3><?= Html::encode($item->title) ?></h3>
                <p><?= Html::encode($item->summary) ?></p>
                <div class="edition-actions">
                    <?= Html::a('FIFA 官方观看 ↗', $item->video_url, ['target' => '_blank', 'rel' => 'noopener noreferrer']) ?>
                    <?php if (isset($item->fixture) && $item->fixture->publication_status === Fixture::PUBLICATION_PUBLISHED && !$item->fixture->isDemo()): ?>
                        <?= Html::a('查看单场战报 ↗', ['/world-cup/view', 'id' => $item->fixture_id]) ?>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
