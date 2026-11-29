<?php
/**
 * 用途：「非FA 世界杯」2026 赛事总览首页：
 *      Config 风格虚线与断角取景语法 × 原创动态鲜艳第一屏 × 滚动多色切换 × It's Nice That 不对称杂志编排。
 * 作者：星河工坊
 */

use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var app\models\Tournament|null $tournament */
/** @var array $stats */
/** @var array $podium */
/** @var app\models\Fixture[] $results */
/** @var app\models\Highlight[] $highlights */
/** @var array $venues */
/** @var array $topTeams */
/** @var array $confederations */
/** @var array $discussion */
/** @var app\models\ProjectTeam|null $team */

$this->title = '赛事总览';
$this->registerCssFile('@web/css/home-2026.css', ['depends' => [AppAsset::class]]);
$this->registerJsFile('@web/js/home-2026.js', ['depends' => [AppAsset::class]]);

$finalMatch = $podium['final'] ?? null;
$thirdMatch = $podium['thirdPlace'] ?? null;
$champion = $podium['champion'] ?? null;
$runnerUp = $podium['runnerUp'] ?? null;
$third = $podium['third'] ?? null;

$leadHighlight = $highlights[0] ?? null;
$subHighlights = array_slice($highlights, 1, 3);

$leadVenue = $venues[0] ?? null;
$secondVenue = $venues[1] ?? null;
$gridVenues = array_slice($venues, 2, 4);

$maxTeamGoals = 1;
foreach ($topTeams as $row) {
    if ($row['goalsFor'] > $maxTeamGoals) {
        $maxTeamGoals = $row['goalsFor'];
    }
}
$totalConfTeams = 0;
foreach ($confederations as $conf) {
    $totalConfTeams += $conf['teams'];
}
$totalConfTeams = max($totalConfTeams, 1);

$confColors = [
    'UEFA' => 'blue',
    'CAF' => 'orange',
    'AFC' => 'mint',
    'CONMEBOL' => 'crimson',
    'CONCACAF' => 'purple',
    'OFC' => 'lime',
];
$countryLabels = [
    'USA' => '美国 · USA',
    'MEX' => '墨西哥 · MEX',
    'CAN' => '加拿大 · CAN',
];
$memberAccents = ['mint', 'lime', 'orange', 'purple'];
?>

<!-- 右侧 Config 风格虚线章节色标进度轨（放大高对比版） -->
<nav class="ed-rail" aria-label="页面章节跳转">
    <a href="#chapter-hero" data-rail="hero" class="is-active" title="00 赛事总览"><em class="ed-rail-label">总览</em><span>00</span><i></i></a>
    <a href="#chapter-results" data-rail="crimson" title="01 荣耀与赛果"><em class="ed-rail-label">赛果</em><span>01</span><i></i></a>
    <a href="#chapter-highlights" data-rail="violet" title="02 经典时刻"><em class="ed-rail-label">集锦</em><span>02</span><i></i></a>
    <a href="#chapter-venues" data-rail="emerald-dark" title="03 球场巡礼"><em class="ed-rail-label">球场</em><span>03</span><i></i></a>
    <a href="#chapter-analytics" data-rail="cobalt" title="04 火力与数据"><em class="ed-rail-label">数据</em><span>04</span><i></i></a>
    <a href="#chapter-team" data-rail="orange" title="05 留言与星河工坊"><em class="ed-rail-label">团队</em><span>05</span><i></i></a>
</nav>

<div class="ed-page">
    <!-- ================================================================
         00 · 第一屏：全宽鲜艳原创动态舞台（非照搬官方图，Config 虚线画布 + 左右张力 + 鼠标微视差）
         ================================================================ -->
    <section id="chapter-hero" class="ed-hero" data-theme-trigger="hero" aria-label="非FA 世界杯 2026 首屏">
        <!-- 鲜艳几何大色域切分（清晰锐利色块，非圆角黑盒） -->
        <div class="ed-hero-colorfield" aria-hidden="true">
            <span class="cf-block cf-a"></span>
            <span class="cf-block cf-b"></span>
            <span class="cf-block cf-c"></span>
            <span class="cf-block cf-d"></span>
        </div>

        <!-- Figma Config 风格 1px 虚线战术坐标网格 + 响应鼠标的十字准星 -->
        <div class="ed-hero-gridlines" aria-hidden="true">
            <div class="ed-pitch-arc"></div>
            <div class="ed-crosshairs" data-crosshair-field>
                <span class="ch" style="--x:12%;--y:18%">+</span>
                <span class="ch" style="--x:38%;--y:14%">+</span>
                <span class="ch" style="--x:64%;--y:22%">+</span>
                <span class="ch" style="--x:88%;--y:16%">+</span>
                <span class="ch" style="--x:24%;--y:56%">+</span>
                <span class="ch" style="--x:52%;--y:48%">+</span>
                <span class="ch" style="--x:82%;--y:62%">+</span>
                <span class="ch" style="--x:14%;--y:82%">+</span>
                <span class="ch" style="--x:48%;--y:84%">+</span>
                <span class="ch" style="--x:91%;--y:84%">+</span>
            </div>
        </div>

        <div class="ed-hero-wrap">
            <!-- 顶行：左右分置的编辑部信息与 4 色实时主题切换器 -->
            <div class="ed-hero-topbar">
                <div class="ed-bracket-tag is-hero-anim">
                    <span class="bt-l" aria-hidden="true">╱</span>
                    <span>EDITION 23 · NORTH AMERICA</span>
                    <span class="bt-r" aria-hidden="true">╲</span>
                </div>

                <div class="ed-hero-rightmeta is-hero-anim">
                    <span class="ed-host-line"><?= Html::encode($tournament && $tournament->hosts ? $tournament->hosts : '加拿大 · 墨西哥 · 美国') ?></span>
                    <span class="ed-sep" aria-hidden="true">│</span>
                    <span class="ed-date-line">2026.06.11 — 07.19</span>
                    <div class="ed-palette-switcher" role="group" aria-label="切换首屏官方色相">
                        <button type="button" data-set-hero="cobalt" class="sw-cobalt is-current" title="皇家电光蓝" aria-label="切换为皇家电光蓝"></button>
                        <button type="button" data-set-hero="emerald" class="sw-emerald" title="美加墨翡翠绿" aria-label="切换为翡翠绿"></button>
                        <button type="button" data-set-hero="crimson" class="sw-crimson" title="炽热正红" aria-label="切换为炽热正红"></button>
                        <button type="button" data-set-hero="violet" class="sw-violet" title="电光紫" aria-label="切换为电光紫"></button>
                    </div>
                </div>
            </div>

            <!-- 主视觉双栏：左主标题与入口 + 右侧非对称“大力神杯 × 真实球场”取景展品 -->
            <div class="ed-hero-stage">
                <div class="ed-hero-headline">
                    <div class="ed-title-lockup">
                        <h1 class="ed-hero-h1">
                            <span class="ed-line-mask"><span class="ed-line-in">非FA 世界杯</span></span>
                            <span class="ed-line-mask">
                                <span class="ed-line-in ed-h1-accent">
                                    <em class="ed-num-frame">
                                        <i class="nf-tl"></i><i class="nf-tr"></i>
                                        2026
                                        <i class="nf-bl"></i><i class="nf-br"></i>
                                    </em>
                                    美加墨全景志
                                </span>
                            </span>
                        </h1>
                    </div>

                    <div class="ed-hero-split-copy">
                        <div class="ed-hero-actions">
                            <?= Html::a('浏览 104 场赛程 <span aria-hidden="true">↗</span>', ['world-cup/index'], ['class' => 'ed-cta ed-cta-solid']) ?>
                            <?= Html::a('淘汰赛晋级树 <span aria-hidden="true">→</span>', ['world-cup/draw', 'view' => 'bracket'], ['class' => 'ed-cta ed-cta-dashed']) ?>
                            <?= Html::a('小组对阵矩阵', ['world-cup/draw', 'view' => 'groups'], ['class' => 'ed-cta-link']) ?>
                        </div>
                    </div>
                </div>

                <!-- 右侧：原创双图杂志拼贴（无圆角框，四角加粗 L 形取景框 + 分层微视差） -->
                <div class="ed-hero-exhibit" data-parallax-stage>
                    <div class="ed-exhibit-secondary" data-parallax-depth="18">
                        <img src="<?= Html::encode(Url::to('@web/images/venues/seattle.jpg')) ?>" alt="2026 世界杯西雅图赛场实景" loading="eager">
                        <span class="ed-photo-cap">LIVE VENUE · SEATTLE 2026</span>
                    </div>

                    <figure class="ed-trophy-frame" data-parallax-depth="10">
                        <span class="cb cb-tl" aria-hidden="true"></span>
                        <span class="cb cb-tr" aria-hidden="true"></span>
                        <span class="cb cb-bl" aria-hidden="true"></span>
                        <span class="cb cb-br" aria-hidden="true"></span>
                        <div class="ed-trophy-crop">
                            <span class="ed-trophy-sheen" aria-hidden="true"></span>
                            <img src="<?= Html::encode(Url::to('@web/images/trophy/world-cup-trophy.png')) ?>" alt="国际足联世界杯大力神杯实拍" loading="eager">
                        </div>
                        <figcaption class="ed-trophy-label">
                            <span>THE TROPHY</span>
                            <b>18K GOLD · 36.8 CM</b>
                        </figcaption>
                    </figure>

                    <?php if ($champion !== null && $finalMatch !== null): ?>
                        <a class="ed-hero-champ-tag" href="<?= Html::encode(Url::to(['world-cup/view', 'id' => $finalMatch->id])) ?>" data-parallax-depth="24">
                            <span class="cb cb-tl" aria-hidden="true"></span>
                            <span class="cb cb-br" aria-hidden="true"></span>
                            <?php if ($champion->flagUrl()): ?>
                                <img class="ed-flag-sm" src="<?= Html::encode(Url::to('@web' . $champion->flagUrl())) ?>" alt="<?= Html::encode($champion->displayName()) ?>国旗">
                            <?php endif; ?>
                            <div class="ed-champ-text">
                                <small>2026 冠军加冕 · 纽约决赛</small>
                                <strong><?= Html::encode($champion->displayName()) ?> <?= Html::encode($finalMatch->displayScore()) ?> <?= Html::encode($runnerUp ? $runnerUp->displayName() : '') ?>（加时）</strong>
                            </div>
                            <span class="ed-arrow" aria-hidden="true">↗</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 首屏底边：通栏 4 列 1px 虚线数据标尺（零毛玻璃、零方框） -->
            <div class="ed-hero-ruler" aria-label="2026 世界杯核心数据标尺">
                <a class="ed-ruler-cell" href="<?= Html::encode(Url::to(['edition/teams'])) ?>">
                    <span class="ed-ruler-idx">01 / TEAMS</span>
                    <strong class="ed-counter" data-count="<?= (int) $stats['teamsCount'] ?>"><?= (int) $stats['teamsCount'] ?></strong>
                    <span class="ed-ruler-desc">参赛国家队 · 六大足联</span>
                </a>
                <a class="ed-ruler-cell" href="<?= Html::encode(Url::to(['world-cup/index'])) ?>">
                    <span class="ed-ruler-idx">02 / FIXTURES</span>
                    <strong class="ed-counter" data-count="<?= (int) $stats['matchesCount'] ?>"><?= (int) $stats['matchesCount'] ?></strong>
                    <span class="ed-ruler-desc">官方完整赛程 · 72小组+32淘汰</span>
                </a>
                <a class="ed-ruler-cell" href="<?= Html::encode(Url::to(['edition/venues'])) ?>">
                    <span class="ed-ruler-idx">03 / STADIUMS</span>
                    <strong class="ed-counter" data-count="<?= (int) $stats['venuesCount'] ?>"><?= (int) $stats['venuesCount'] ?></strong>
                    <span class="ed-ruler-desc">美加墨主办球场 · 三国十六城</span>
                </a>
                <a class="ed-ruler-cell" href="<?= Html::encode(Url::to(['edition/stats'])) ?>">
                    <span class="ed-ruler-idx">04 / GOALS</span>
                    <strong class="ed-counter" data-count="<?= (int) $stats['totalGoals'] ?>"><?= (int) $stats['totalGoals'] ?></strong>
                    <span class="ed-ruler-desc">官方总进球 · 场均 <?= Html::encode(number_format((float) $stats['avgGoals'], 2)) ?> 球</span>
                </a>
            </div>
        </div>

        <!-- 首屏底部流动赛事信息带（悬停即暂停） -->
        <div class="ed-marquee" aria-hidden="true">
            <div class="ed-marquee-track">
                <?php for ($loop = 0; $loop < 2; $loop++): ?>
                    <span>非FA 世界杯 2026</span><b>+</b>
                    <span>CANADA · MÉXICO · USA</span><b>+</b>
                    <span>FINAL: ESP 1:0 ARG (AET)</span><b>+</b>
                    <span>3RD PLACE: FRA 4:6 ENG</span><b>+</b>
                    <span>48 TEAMS · 104 MATCHES · 16 VENUES · <?= (int) $stats['totalGoals'] ?> GOALS</span><b>+</b>
                    <span>星河工坊 · 互联网数据库开发</span><b>+</b>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- ================================================================
         01 · 荣耀领奖台与焦点赛果（滚动切换至：暖绯红纸 #FFF2EC + 正红/炽橙虚线）
         ================================================================ -->
    <section id="chapter-results" class="ed-chapter ed-chapter-results" data-theme-trigger="crimson" aria-labelledby="h-results">
        <div class="ed-inner">
            <header class="ed-chap-head ed-reveal">
                <div class="ed-chap-left">
                    <span class="ed-chap-no">⌜ 01 ⌝</span>
                    <h2 id="h-results">荣耀领奖台<br>与焦点赛果</h2>
                </div>
                <div class="ed-chap-right">
                    <p>从阿兹特克揭幕哨到新泽西加时终场，48 支球队历经 39 天 104 场对决决出最终座次。</p>
                    <?= Html::a('进入全部 104 场赛程赛果 ↗', ['world-cup/index'], ['class' => 'ed-dash-btn']) ?>
                </div>
            </header>

            <?php if ($champion !== null && $runnerUp !== null && $third !== null): ?>
                <div class="ed-podium-strip ed-reveal">
                    <article class="ed-podium-col is-champion ed-bracket-hover">
                        <span class="cb cb-tl" aria-hidden="true"></span>
                        <span class="cb cb-tr" aria-hidden="true"></span>
                        <span class="cb cb-bl" aria-hidden="true"></span>
                        <span class="cb cb-br" aria-hidden="true"></span>
                        <div class="ed-podium-meta">
                            <span class="ed-rank-chip chip-gold">01 · CHAMPION 冠军</span>
                            <span class="ed-stars" aria-label="历史夺冠 <?= (int) $champion->titles_count ?> 次"><?= str_repeat('★', (int) $champion->titles_count) ?></span>
                        </div>
                        <div class="ed-podium-main">
                            <?php if ($champion->flagUrl()): ?>
                                <img class="ed-flag-lg" src="<?= Html::encode(Url::to('@web' . $champion->flagUrl())) ?>" alt="<?= Html::encode($champion->displayName()) ?>国旗">
                            <?php endif; ?>
                            <div>
                                <h3><?= Html::encode($champion->displayName()) ?></h3>
                                <p><?= Html::encode($champion->name) ?> · <?= Html::encode($champion->confederationLabel()) ?></p>
                            </div>
                        </div>
                        <?php if ($finalMatch !== null): ?>
                            <?= Html::a('决赛加时 1:0 胜阿根廷 · 查看战报 ↗', ['world-cup/view', 'id' => $finalMatch->id], ['class' => 'ed-podium-link']) ?>
                        <?php endif; ?>
                    </article>

                    <article class="ed-podium-col">
                        <div class="ed-podium-meta">
                            <span class="ed-rank-chip">02 · RUNNER-UP 亚军</span>
                            <span class="ed-stars" aria-label="历史夺冠 <?= (int) $runnerUp->titles_count ?> 次"><?= str_repeat('★', (int) $runnerUp->titles_count) ?></span>
                        </div>
                        <div class="ed-podium-main">
                            <?php if ($runnerUp->flagUrl()): ?>
                                <img class="ed-flag-lg" src="<?= Html::encode(Url::to('@web' . $runnerUp->flagUrl())) ?>" alt="<?= Html::encode($runnerUp->displayName()) ?>国旗">
                            <?php endif; ?>
                            <div>
                                <h3><?= Html::encode($runnerUp->displayName()) ?></h3>
                                <p><?= Html::encode($runnerUp->name) ?> · <?= Html::encode($runnerUp->confederationLabel()) ?></p>
                            </div>
                        </div>
                        <?= Html::a('卫冕冠军再入决赛 · 看淘汰赛晋级树 ↗', ['world-cup/draw', 'view' => 'bracket'], ['class' => 'ed-podium-link']) ?>
                    </article>

                    <article class="ed-podium-col">
                        <div class="ed-podium-meta">
                            <span class="ed-rank-chip">03 · THIRD PLACE 季军</span>
                            <span class="ed-stars" aria-label="历史夺冠 <?= (int) $third->titles_count ?> 次"><?= str_repeat('★', (int) $third->titles_count) ?></span>
                        </div>
                        <div class="ed-podium-main">
                            <?php if ($third->flagUrl()): ?>
                                <img class="ed-flag-lg" src="<?= Html::encode(Url::to('@web' . $third->flagUrl())) ?>" alt="<?= Html::encode($third->displayName()) ?>国旗">
                            <?php endif; ?>
                            <div>
                                <h3><?= Html::encode($third->displayName()) ?></h3>
                                <p><?= Html::encode($third->name) ?> · <?= Html::encode($third->confederationLabel()) ?></p>
                            </div>
                        </div>
                        <?php if ($thirdMatch !== null): ?>
                            <?= Html::a('迈阿密 6:4 力克法国 · 查看季军战 ↗', ['world-cup/view', 'id' => $thirdMatch->id], ['class' => 'ed-podium-link']) ?>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endif; ?>

            <div class="ed-results-editorial ed-reveal">
                <figure class="ed-results-feature ed-bracket-hover">
                    <span class="cb cb-tl" aria-hidden="true"></span>
                    <span class="cb cb-tr" aria-hidden="true"></span>
                    <span class="cb cb-bl" aria-hidden="true"></span>
                    <span class="cb cb-br" aria-hidden="true"></span>
                    <div class="ed-photo-wrap">
                        <img src="<?= Html::encode(Url::to('@web/images/venues/new-york-new-jersey.jpg')) ?>" alt="2026 世界杯决赛举办地纽约/新泽西大都会人寿球场" loading="lazy">
                    </div>
                    <figcaption class="ed-feature-cap">
                        <span class="ed-cap-tag">FINAL STAGE · 2026.07.20</span>
                        <h3>纽约/新泽西大都会人寿球场见证西班牙加时登顶</h3>
                        <p>82,500 席座无虚席，斗牛士军团以 1:0 绝杀卫冕冠军阿根廷，继 2010 年后第二度捧起大力神杯。</p>
                        <?php if ($finalMatch !== null): ?>
                            <?= Html::a('阅读决赛完整战报 ↗', ['world-cup/view', 'id' => $finalMatch->id], ['class' => 'ed-text-arrow']) ?>
                        <?php endif; ?>
                    </figcaption>
                </figure>

                <div class="ed-score-column">
                    <div class="ed-col-label">
                        <span>RECENT KNOCKOUT SCORES</span>
                        <span>北京时间 UTC+08:00</span>
                    </div>
                    <ul class="ed-score-list">
                        <?php foreach ($results as $fixture): ?>
                            <?php
                            $homeWins = $fixture->isFinished() && (
                                $fixture->winner_side === 'home'
                                || ($fixture->winner_side === null && (int) $fixture->home_score > (int) $fixture->away_score)
                            );
                            $awayWins = $fixture->isFinished() && (
                                $fixture->winner_side === 'away'
                                || ($fixture->winner_side === null && (int) $fixture->away_score > (int) $fixture->home_score)
                            );
                            ?>
                            <li class="ed-score-row">
                                <a href="<?= Html::encode(Url::to(['world-cup/view', 'id' => $fixture->id])) ?>">
                                    <div class="ed-sr-meta">
                                        <span class="ed-sr-stage"><?= Html::encode($fixture->stageLabel()) ?><?php if ($fixture->group_name): ?> · <?= Html::encode($fixture->group_name) ?>组<?php endif; ?></span>
                                        <time><?= Html::encode($fixture->kickoffAtBeijing()->format('m.d H:i')) ?></time>
                                        <?php if ($fixture->decided_by === 'extra-time'): ?>
                                            <em class="ed-sr-note">加时</em>
                                        <?php elseif ($fixture->decided_by === 'penalties'): ?>
                                            <em class="ed-sr-note">点球 <?= (int) $fixture->home_penalties ?>:<?= (int) $fixture->away_penalties ?></em>
                                        <?php elseif ($fixture->isDemo()): ?>
                                            <em class="ed-sr-note">演示</em>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ed-sr-board">
                                        <span class="ed-sr-team <?= $homeWins ? 'is-win' : '' ?>">
                                            <?php if ($fixture->homeTeam->flagUrl()): ?>
                                                <img class="ed-flag-sm" src="<?= Html::encode(Url::to('@web' . $fixture->homeTeam->flagUrl())) ?>" alt="<?= Html::encode($fixture->homeTeam->displayName()) ?>">
                                            <?php endif; ?>
                                            <span><?= Html::encode($fixture->homeTeam->displayName()) ?></span>
                                        </span>
                                        <strong class="ed-sr-score"><?= Html::encode($fixture->displayScore() ?? '—') ?></strong>
                                        <span class="ed-sr-team ed-sr-away <?= $awayWins ? 'is-win' : '' ?>">
                                            <span><?= Html::encode($fixture->awayTeam->displayName()) ?></span>
                                            <?php if ($fixture->awayTeam->flagUrl()): ?>
                                                <img class="ed-flag-sm" src="<?= Html::encode(Url::to('@web' . $fixture->awayTeam->flagUrl())) ?>" alt="<?= Html::encode($fixture->awayTeam->displayName()) ?>">
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="ed-sr-venue">
                                        <span><?= Html::encode($fixture->venue->displayCity()) ?> · <?= Html::encode($fixture->venue->displayName()) ?></span>
                                        <span class="ed-sr-go" aria-hidden="true">↗</span>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         02 · 经典时刻与官方集锦（滚动切换至：浅薰衣草 #F1EBFF + 电光紫虚线）
         ================================================================ -->
    <?php if ($highlights !== []): ?>
        <section id="chapter-highlights" class="ed-chapter ed-chapter-highlights" data-theme-trigger="violet" aria-labelledby="h-highlights">
            <div class="ed-inner ed-magazine-split">
                <aside class="ed-mag-rail ed-reveal">
                    <span class="ed-chap-no">⌜ 02 ⌝</span>
                    <h2 id="h-highlights">经典时刻<br>与官方集锦</h2>
                    <p>精选数据库收录的 10 场 2026 标志性战役，一键联动站内战报与 FIFA 官方视频入口。</p>
                    <?= Html::a('浏览全部精选时刻 ↗', ['edition/stats', '#' => 'highlights'], ['class' => 'ed-dash-btn']) ?>
                </aside>

                <div class="ed-mag-body">
                    <?php if ($leadHighlight !== null): ?>
                        <?php $leadCover = $leadHighlight->resolvedCoverImage(); ?>
                        <article class="ed-hl-lead ed-bracket-hover ed-reveal">
                            <span class="cb cb-tl" aria-hidden="true"></span>
                            <span class="cb cb-tr" aria-hidden="true"></span>
                            <span class="cb cb-bl" aria-hidden="true"></span>
                            <span class="cb cb-br" aria-hidden="true"></span>
                            <div class="ed-hl-lead-photo ed-photo-wrap">
                                <?php if ($leadCover): ?>
                                    <img src="<?= Html::encode(Url::to('@web' . $leadCover)) ?>" alt="<?= Html::encode($leadHighlight->title) ?>" loading="lazy">
                                <?php endif; ?>
                            </div>
                            <div class="ed-hl-lead-copy">
                                <div class="ed-hl-meta">
                                    <span class="ed-tag-square"><?= Html::encode($leadHighlight->tag) ?></span>
                                    <?php if ($leadHighlight->fixture !== null): ?>
                                        <span class="ed-mono-score"><?= Html::encode($leadHighlight->fixture->homeTeam->code . ' ' . ($leadHighlight->fixture->displayScore() ?? '') . ' ' . $leadHighlight->fixture->awayTeam->code) ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3><?= Html::encode($leadHighlight->title) ?></h3>
                                <p><?= Html::encode($leadHighlight->summary) ?></p>
                                <div class="ed-hl-actions">
                                    <?php if ($leadHighlight->fixture !== null): ?>
                                        <?= Html::a('阅读单场战报 →', ['world-cup/view', 'id' => $leadHighlight->fixture->id], ['class' => 'ed-text-arrow']) ?>
                                    <?php endif; ?>
                                    <?= Html::a('FIFA 官方页面 ↗', $leadHighlight->video_url, ['target' => '_blank', 'rel' => 'noopener noreferrer', 'class' => 'ed-ext-link']) ?>
                                </div>
                            </div>
                        </article>
                    <?php endif; ?>

                    <div class="ed-hl-trio">
                        <?php foreach ($subHighlights as $idx => $item): ?>
                            <?php $cover = $item->resolvedCoverImage(); ?>
                            <article class="ed-hl-item ed-reveal">
                                <div class="ed-hl-thumb ed-photo-wrap">
                                    <?php if ($cover): ?>
                                        <img src="<?= Html::encode(Url::to('@web' . $cover)) ?>" alt="<?= Html::encode($item->title) ?>" loading="lazy">
                                    <?php endif; ?>
                                    <span class="ed-hl-idx">0<?= $idx + 2 ?></span>
                                </div>
                                <div class="ed-hl-meta">
                                    <span class="ed-tag-square"><?= Html::encode($item->tag) ?></span>
                                    <?php if ($item->fixture !== null): ?>
                                        <span class="ed-mono-score"><?= Html::encode($item->fixture->homeTeam->code . ' ' . ($item->fixture->displayScore() ?? '') . ' ' . $item->fixture->awayTeam->code) ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3><?= Html::encode($item->title) ?></h3>
                                <p><?= Html::encode($item->summary) ?></p>
                                <div class="ed-hl-actions">
                                    <?php if ($item->fixture !== null): ?>
                                        <?= Html::a('战报详情 →', ['world-cup/view', 'id' => $item->fixture->id], ['class' => 'ed-text-arrow']) ?>
                                    <?php endif; ?>
                                    <?= Html::a('官方观看 ↗', $item->video_url, ['target' => '_blank', 'rel' => 'noopener noreferrer', 'class' => 'ed-ext-link']) ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ================================================================
         03 · 美加墨球场实景巡礼（暗色摄影画廊反转：#02382D 深翠绿 + #55FCD9 荧光薄荷虚线！）
         ================================================================ -->
    <section id="chapter-venues" class="ed-chapter ed-chapter-venues" data-theme-trigger="emerald-dark" aria-labelledby="h-venues">
        <div class="ed-inner">
            <header class="ed-chap-head ed-reveal">
                <div class="ed-chap-left">
                    <span class="ed-chap-no">⌜ 03 ⌝</span>
                    <h2 id="h-venues">美加墨球场<br>实景摄影巡礼</h2>
                </div>
                <div class="ed-chap-right">
                    <p>横跨北美三大主办国、16 座城市、4 个时区。从阿兹特克高原圣殿到曼哈顿天际线下的决赛主场，每一座球场都承载着独特足球记忆。</p>
                    <span class="ed-venue-counter-tag">USA 11 · MEX 03 · CAN 02</span>
                    <?= Html::a('浏览全部球场 ↗', ['edition/venues'], ['class' => 'ed-dash-btn']) ?>
                </div>
            </header>

            <div class="ed-gallery-top ed-reveal">
                <?php foreach (array_filter([$leadVenue, $secondVenue]) as $vIdx => $entry): ?>
                    <?php /** @var app\models\Venue $v */ $v = $entry['venue']; ?>
                    <article class="ed-gallery-hero-item <?= $vIdx === 0 ? 'is-primary' : 'is-secondary' ?> ed-bracket-hover">
                        <span class="cb cb-tl" aria-hidden="true"></span>
                        <span class="cb cb-tr" aria-hidden="true"></span>
                        <span class="cb cb-bl" aria-hidden="true"></span>
                        <span class="cb cb-br" aria-hidden="true"></span>
                        <div class="ed-gallery-photo ed-photo-wrap">
                            <img src="<?= Html::encode(Url::to('@web' . $v->image_path)) ?>" alt="<?= Html::encode($v->displayName()) ?>实景" loading="lazy">
                            <span class="ed-gallery-flag"><?= Html::encode($countryLabels[$v->country] ?? $v->countryLabel()) ?></span>
                            <span class="ed-gallery-telemetry"><?= (int) $entry['matchesCount'] ?> 场 · <?= (int) $entry['goalsCount'] ?> 球</span>
                        </div>
                        <div class="ed-gallery-meta">
                            <div class="ed-gm-top">
                                <h3><?= Html::encode($v->displayName()) ?></h3>
                                <?php if ($v->capacity): ?>
                                    <span class="ed-gm-cap"><?= number_format((int) $v->capacity) ?> SEATS</span>
                                <?php endif; ?>
                            </div>
                            <p class="ed-gm-sub"><?= Html::encode($v->displayCity()) ?> · <?= Html::encode($v->name) ?></p>
                            <p class="ed-gm-desc"><?= Html::encode($v->summary) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="ed-gallery-strip ed-reveal">
                <?php foreach ($gridVenues as $gIdx => $entry): ?>
                    <?php /** @var app\models\Venue $v */ $v = $entry['venue']; ?>
                    <article class="ed-gallery-card ed-bracket-hover">
                        <span class="cb cb-tl" aria-hidden="true"></span>
                        <span class="cb cb-br" aria-hidden="true"></span>
                        <div class="ed-gallery-photo ed-photo-wrap">
                            <img src="<?= Html::encode(Url::to('@web' . $v->image_path)) ?>" alt="<?= Html::encode($v->displayName()) ?>实景" loading="lazy">
                            <span class="ed-gallery-flag"><?= Html::encode($countryLabels[$v->country] ?? $v->countryLabel()) ?></span>
                        </div>
                        <div class="ed-gallery-meta">
                            <div class="ed-gm-top">
                                <h3><?= Html::encode($v->displayName()) ?></h3>
                            </div>
                            <div class="ed-gm-stats">
                                <span><?= Html::encode($v->displayCity()) ?></span>
                                <span class="ed-gm-capacity"><?= $v->capacity ? number_format((int) $v->capacity) . ' 席' : '' ?></span>
                                <b><?= (int) $entry['matchesCount'] ?> 场 / <?= (int) $entry['goalsCount'] ?> 球</b>
                            </div>
                            <p class="ed-gm-desc"><?= Html::encode($v->summary) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================================================================
         04 · 球队火力榜与赛事数据看板
         ================================================================ -->
    <section id="chapter-analytics" class="ed-chapter ed-chapter-analytics" data-theme-trigger="cobalt" aria-labelledby="h-analytics">
        <div class="ed-inner">
            <header class="ed-chap-head ed-reveal">
                <div class="ed-chap-left">
                    <span class="ed-chap-no">⌜ 04 ⌝</span>
                    <h2 id="h-analytics">球队火力榜<br>与蓝图数据看板</h2>
                </div>
                <div class="ed-chap-right">
                    <p>2026 美加墨全届 104 场官方赛果实时统计</p>
                    <?= Html::a('打开完整数据看板 ↗', ['edition/stats'], ['class' => 'ed-dash-btn']) ?>
                    <?= Html::a('查看小组积分与对阵矩阵 ↗', ['world-cup/draw', 'view' => 'groups'], ['class' => 'ed-dash-btn']) ?>
                </div>
            </header>

            <div class="ed-blueprint-grid ed-reveal">
                <div class="ed-bp-panel ed-bp-teams ed-bracket-hover">
                    <span class="cb cb-tl" aria-hidden="true"></span>
                    <span class="cb cb-tr" aria-hidden="true"></span>
                    <span class="cb cb-bl" aria-hidden="true"></span>
                    <span class="cb cb-br" aria-hidden="true"></span>
                    <div class="ed-bp-head">
                        <h3>TOP 06 · 球队进攻火力榜</h3>
                        <span>GOALS SCORED / 104 MATCHES</span>
                    </div>
                    <ol class="ed-rank-rows">
                        <?php foreach ($topTeams as $rank => $row): ?>
                            <?php /** @var app\models\NationalTeam $t */ $t = $row['team']; $pct = round(($row['goalsFor'] / $maxTeamGoals) * 100, 1); ?>
                            <li class="ed-rank-row">
                                <span class="ed-rank-num"><?= sprintf('%02d', $rank + 1) ?></span>
                                <div class="ed-rank-body">
                                    <div class="ed-rank-top">
                                        <span class="ed-rank-name">
                                            <?php if ($t->flagUrl()): ?>
                                                <img class="ed-flag-sm" src="<?= Html::encode(Url::to('@web' . $t->flagUrl())) ?>" alt="<?= Html::encode($t->displayName()) ?>">
                                            <?php endif; ?>
                                            <strong><?= Html::encode($t->displayName()) ?></strong>
                                            <small><?= Html::encode($t->code) ?> · <?= Html::encode($t->confederationLabel()) ?></small>
                                        </span>
                                        <span class="ed-rank-stat"><b><?= (int) $row['goalsFor'] ?></b> 球 <em>(<?= (int) $row['played'] ?>场 <?= (int) $row['wins'] ?>胜)</em></span>
                                    </div>
                                    <div class="ed-bar-rail">
                                        <div class="ed-bar-ink bar-rank-<?= $rank + 1 ?>" data-bar-width="<?= $pct ?>%"></div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <div class="ed-bp-panel ed-bp-conf">
                    <div class="ed-bp-head">
                        <h3>48 TEAMS · 六大足联席位分布</h3>
                        <span>CONFEDERATIONS</span>
                    </div>
                    <div class="ed-conf-rows">
                        <?php foreach ($confederations as $conf): ?>
                            <?php $pct = round(($conf['teams'] / $totalConfTeams) * 100, 1); $cColor = $confColors[$conf['code']] ?? 'blue'; ?>
                            <div class="ed-conf-item">
                                <div class="ed-conf-top">
                                    <strong><?= Html::encode($conf['label']) ?> <span><?= Html::encode($conf['code']) ?></span></strong>
                                    <b><?= (int) $conf['teams'] ?> 队 · <?= $pct ?>%</b>
                                </div>
                                <div class="ed-bar-rail">
                                    <div class="ed-bar-ink bar-conf-<?= $cColor ?>" data-bar-width="<?= $pct ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="ed-telemetry-trio">
                        <div class="ed-tel-cell">
                            <span>场均进球</span>
                            <strong><?= Html::encode(number_format((float) $stats['avgGoals'], 2)) ?></strong>
                        </div>
                        <div class="ed-tel-cell">
                            <span>加时决胜</span>
                            <strong><?= (int) $stats['extraTimeCount'] ?> 场</strong>
                        </div>
                        <div class="ed-tel-cell">
                            <span>点球大战</span>
                            <strong><?= (int) $stats['penaltiesCount'] ?> 场</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================
         05 · 球迷留言与星河工坊
         ================================================================ -->
    <section id="chapter-team" class="ed-chapter ed-chapter-team" data-theme-trigger="orange" aria-labelledby="h-team">
        <div class="ed-inner ed-closing-grid">
            <div class="ed-closing-fans ed-reveal">
                <span class="ed-chap-no">⌜ 05 · A ⌝</span>
                <h2>球迷留言墙</h2>
                <p class="ed-closing-desc">访客无需登录即可提交留言，经后台审核留痕后公开展示，验证前后台同库读写闭环。</p>

                <?php if (($discussion['messages'] ?? []) === []): ?>
                    <div class="ed-fans-empty ed-bracket-hover">
                        <span class="cb cb-tl" aria-hidden="true"></span>
                        <span class="cb cb-br" aria-hidden="true"></span>
                        <p>暂无公开留言——欢迎写下你最难忘的 2026 瞬间、支持的国家队或对「非FA 世界杯」的建议。</p>
                    </div>
                <?php else: ?>
                    <ul class="ed-fans-stream">
                        <?php foreach ($discussion['messages'] as $msg): ?>
                            <li>
                                <div class="ed-fan-meta">
                                    <strong><?= Html::encode($msg['nickname']) ?></strong>
                                    <time><?= Html::encode(substr((string) $msg['created_at'], 0, 10)) ?></time>
                                </div>
                                <p><?= Html::encode($msg['body']) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="ed-closing-actions">
                    <?= Html::a('进入球迷留言板 / 写留言 ↗', ['guestbook/index'], ['class' => 'ed-dash-btn']) ?>
                </div>
            </div>

            <div class="ed-closing-team ed-reveal">
                <div class="ed-team-head">
                    <div>
                        <span class="ed-chap-no">⌜ 05 · B ⌝</span>
                        <h2 id="h-team"><?= Html::encode($team ? $team->name : '星河工坊') ?></h2>
                    </div>
                    <div class="ed-team-nav">
                        <?= Html::a('团队详情 ↗', ['team/index'], ['class' => 'ed-dash-btn']) ?>
                        <?= Html::a('作业下载 ↗', ['download/index'], ['class' => 'ed-dash-btn']) ?>
                    </div>
                </div>
                <p class="ed-closing-desc"><?= Html::encode($team ? $team->summary : '') ?></p>

                <div class="ed-roster-grid">
                    <?php foreach ($team ? $team->members : [] as $idx => $member): ?>
                        <?php
                        $accent = $memberAccents[$idx % count($memberAccents)];
                        $avatar = $member->avatar_path ?: ($member->contribution['avatar'] ?? null);
                        $studentId = $member->contribution['student_id'] ?? '';
                        ?>
                        <a class="ed-roster-card roster-<?= $accent ?> ed-bracket-hover" href="<?= Html::encode(Url::to(['team/member', 'id' => $member->id])) ?>">
                            <span class="cb cb-tl" aria-hidden="true"></span>
                            <span class="cb cb-tr" aria-hidden="true"></span>
                            <span class="cb cb-bl" aria-hidden="true"></span>
                            <span class="cb cb-br" aria-hidden="true"></span>
                            <div class="ed-roster-photo ed-photo-wrap">
                                <?php if ($avatar): ?>
                                    <img src="<?= Html::encode(Url::to('@web' . $avatar)) ?>" alt="<?= Html::encode($member->display_name) ?>" loading="lazy">
                                <?php endif; ?>
                                <span class="ed-roster-no"><?= Html::encode($member->contribution['number'] ?? sprintf('%02d', $idx + 1)) ?></span>
                            </div>
                            <div class="ed-roster-meta">
                                <strong><?= Html::encode($member->display_name) ?></strong>
                                <?php if ($studentId !== ''): ?>
                                    <span class="ed-roster-sid"><?= Html::encode($studentId) ?></span>
                                <?php endif; ?>
                                <span class="ed-roster-role"><?= Html::encode($member->role) ?></span>
                                <?php if (!empty($member->contribution['issues'])): ?>
                                    <div class="ed-roster-issues" aria-label="负责任务">
                                        <?php foreach ($member->contribution['issues'] as $iss): ?>
                                            <span><?= Html::encode($iss['id']) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</div>
