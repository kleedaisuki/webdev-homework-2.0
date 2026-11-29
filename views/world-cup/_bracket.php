<?php
/**
 * 用途：2026 淘汰赛晋级树（左右双翼对称 + 中央大力神杯/决赛/冠军/季军荣誉中轴，深绯红同色系暗室舞台）。
 * 作者：孙锘梵（2410868，成员3）；星河工坊双翼对称重构
 */

use app\models\BracketLayout;
use app\models\Fixture;
use yii\helpers\Html;
use yii\helpers\Url;

$teamCatalog = $teamCatalog ?? [];
$sym = BracketLayout::arrangeSymmetrical($matches);
$layout = $sym ?? BracketLayout::arrange($matches);
$isSym = ($layout['mode'] ?? 'linear') === 'symmetrical';

$final = $isSym ? $layout['final'] : ($layout['columns']['final'][0] ?? null);
$championCode = $final !== null && $final['winnerSide'] !== null ? $final[$final['winnerSide']]['code'] : null;
$championPath = $championOnly && $source === 'official' && $championCode !== null
    ? array_filter($layout['nodes'], static fn (array $match): bool =>
        $match['winnerSide'] !== null && $match[$match['winnerSide']]['code'] === $championCode)
    : [];

$stageShort = [
    'round-of-32' => '32 强',
    'round-of-16' => '16 强',
    'quarter-final' => '1/4 决赛',
    'semi-final' => '半决赛',
];
?>
<div class="edition-bracket-toolbar">
    <?php if ($championCode !== null && $source === 'official'): ?>
        <div class="edition-bracket-controls">
            <?= Html::a($championOnly ? '显示全部晋级路线' : '高亮冠军之路 ★', [
                'world-cup/draw', 'view' => 'bracket', 'path' => $championOnly ? null : 'champion',
            ], ['class' => 'edition-button', 'aria-pressed' => $championOnly ? 'true' : 'false']) ?>
        </div>
    <?php endif; ?>
    <nav class="bracket-jump" aria-label="跳到半区或轮次">
        <?php if ($isSym): ?>
            <?= Html::a('左半区（32强→半决赛）', '#bracket-left-wing') ?>
            <?= Html::a('决赛 · 冠军 · 季军中轴', '#bracket-center-axis') ?>
            <?= Html::a('右半区（半决赛←32强）', '#bracket-right-wing') ?>
        <?php else: ?>
            <?php foreach ($layout['columns'] as $stage => $round): ?>
                <?= Html::a(Fixture::KNOCKOUT_ROUNDS[$stage], '#' . ($round === [] ? 'round-' : 'first-') . $stage) ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </nav>
</div>

<?php if ($isSym): ?>
    <?php
    $champMeta = $championCode !== null ? ($teamCatalog[$championCode] ?? null) : null;
    $champNameZh = $champMeta['nameZh'] ?? ($championCode !== null ? $final[$final['winnerSide']]['name'] : '');
    $champFlag = $champMeta['flag'] ?? null;
    $champTitles = $champMeta['titles'] ?? 0;

    $finalDate = '';
    if (!empty($final['kickoffAt'])) {
        $finalDate = (new \DateTimeImmutable($final['kickoffAt'], new \DateTimeZone('UTC')))
            ->setTimezone(new \DateTimeZone('Asia/Shanghai'))
            ->format('Y.m.d H:i');
    }
    $thirdMatch = $layout['thirdPlace'][0] ?? null;
    $leftOrder = ['round-of-32', 'round-of-16', 'quarter-final', 'semi-final'];
    $rightOrder = ['semi-final', 'quarter-final', 'round-of-16', 'round-of-32'];
    ?>
    <div class="bracket-scroll is-symmetrical<?= $championOnly ? ' is-champion-focus' : '' ?>" tabindex="0" aria-label="2026 淘汰赛左右双翼晋级树，宽屏全景展示，窄屏可横向滚动">
        <span class="cb cb-tl" aria-hidden="true"></span>
        <span class="cb cb-tr" aria-hidden="true"></span>
        <span class="cb cb-bl" aria-hidden="true"></span>
        <span class="cb cb-br" aria-hidden="true"></span>

        <div class="bracket-board-sym">
            <div class="bracket-headings-sym">
                <?php foreach ($leftOrder as $stage): ?>
                    <h2 id="left-<?= $stage ?>"><?= $stageShort[$stage] ?></h2>
                <?php endforeach; ?>
                <h2 class="is-center-head" id="bracket-center-axis">THE ROAD TO THE FINAL</h2>
                <?php foreach ($rightOrder as $stage): ?>
                    <h2 id="right-<?= $stage ?>"><?= $stageShort[$stage] ?></h2>
                <?php endforeach; ?>
            </div>

            <div class="bracket-body-sym" style="--bracket-height: <?= (int) $layout['height'] ?>px">
                <svg class="bracket-lines" viewBox="0 0 <?= (int) $layout['viewWidth'] ?> <?= (int) $layout['height'] ?>" preserveAspectRatio="none" aria-hidden="true">
                    <?php foreach ($layout['connections'] as $index => $path): ?>
                        <?php [$from, $to] = $layout['connectionNodes'][$index]; ?>
                        <path d="<?= $path ?>"<?= isset($championPath[$from], $championPath[$to]) ? ' class="edition-champion-line"' : '' ?> vector-effect="non-scaling-stroke" />
                    <?php endforeach; ?>
                </svg>

                <!-- 左半区：32强 → 16强 → 8强 → 半决赛 -->
                <?php foreach ($leftOrder as $colIdx => $stage): ?>
                    <div class="bracket-round is-left-wing"<?= $colIdx === 0 ? ' id="bracket-left-wing"' : '' ?> role="group" aria-labelledby="left-<?= $stage ?>">
                        <?php foreach ($layout['left'][$stage] as $match): ?>
                            <div class="bracket-node<?= isset($championPath[$match['key']]) ? ' edition-champion-node' : '' ?>" style="--bracket-center: <?= (int) $layout['positions'][$match['key']] ?>px">
                                <?= $this->render('_bracket-match', ['match' => $match, 'nodes' => $layout['nodes'], 'teamCatalog' => $teamCatalog, 'wing' => 'left']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <!-- 中央荣誉中轴：大力神杯 + 决赛大卡 + 冠军加冕 + 季军战 -->
                <div class="bracket-center-col" role="group" aria-labelledby="bracket-center-axis" style="--final-center: <?= (int) $layout['finalCenter'] ?>px">
                    <div class="bc-trophy-stage" aria-hidden="true">
                        <span class="bc-trophy-ring"></span>
                        <img src="<?= Html::encode(Url::to('@web/images/trophy/world-cup-trophy.png')) ?>" alt="" loading="eager">
                        <span class="bc-trophy-kicker">FIFA WORLD CUP 2026</span>
                    </div>

                    <?php
                    $fHomeCode = $final['home']['code'];
                    $fAwayCode = $final['away']['code'];
                    $fHomeName = $teamCatalog[$fHomeCode]['nameZh'] ?? $final['home']['name'];
                    $fAwayName = $teamCatalog[$fAwayCode]['nameZh'] ?? $final['away']['name'];
                    $fHomeFlag = $teamCatalog[$fHomeCode]['flag'] ?? null;
                    $fAwayFlag = $teamCatalog[$fAwayCode]['flag'] ?? null;
                    $fHomeWin = $final['winnerSide'] === 'home';
                    $fAwayWin = $final['winnerSide'] === 'away';
                    ?>
                    <a class="bc-final-card ed-bracket-hover<?= isset($championPath[$final['key']]) ? ' edition-champion-final' : '' ?>" href="<?= Html::encode($final['detailUrl']) ?>">
                        <span class="cb cb-tl" aria-hidden="true"></span>
                        <span class="cb cb-tr" aria-hidden="true"></span>
                        <span class="cb cb-bl" aria-hidden="true"></span>
                        <span class="cb cb-br" aria-hidden="true"></span>
                        <span class="bc-final-kicker">THE FINAL · 决赛</span>
                        <span class="bc-final-date"><?= Html::encode($finalDate) ?></span>
                        <div class="bc-final-matchup">
                            <span class="bc-f-team<?= $fHomeWin ? ' is-winner' : ($final['winnerSide'] ? ' is-loser' : '') ?>">
                                <?php if ($fHomeFlag): ?><img src="<?= Html::encode(Url::to('@web' . $fHomeFlag)) ?>" alt=""><?php endif; ?>
                                <strong><?= Html::encode($fHomeName) ?></strong>
                            </span>
                            <span class="bc-f-score">
                                <b><?= $final['score'] !== null ? Html::encode($final['score']['home'] . ':' . $final['score']['away']) : 'VS' ?></b>
                                <?php if ($final['decidedBy'] === 'extra-time'): ?>
                                    <small>加时决胜</small>
                                <?php elseif ($final['decidedBy'] === 'penalties' && !empty($final['penalties'])): ?>
                                    <small>点球 <?= Html::encode(implode('-', $final['penalties'])) ?></small>
                                <?php endif; ?>
                            </span>
                            <span class="bc-f-team<?= $fAwayWin ? ' is-winner' : ($final['winnerSide'] ? ' is-loser' : '') ?>">
                                <?php if ($fAwayFlag): ?><img src="<?= Html::encode(Url::to('@web' . $fAwayFlag)) ?>" alt=""><?php endif; ?>
                                <strong><?= Html::encode($fAwayName) ?></strong>
                            </span>
                        </div>
                    </a>

                    <?php if ($championCode !== null): ?>
                        <div class="bc-champion-plaque">
                            <?php if ($champFlag): ?>
                                <img class="bc-champ-flag" src="<?= Html::encode(Url::to('@web' . $champFlag)) ?>" alt="<?= Html::encode($champNameZh) ?>国旗">
                            <?php endif; ?>
                            <div class="bc-champ-copy">
                                <span class="bc-champ-tag">2026 CHAMPION · 冠军</span>
                                <strong><?= Html::encode($champNameZh) ?></strong>
                                <?php if ($champTitles > 0): ?>
                                    <span class="bc-champ-stars" aria-label="历史夺冠 <?= $champTitles ?> 次"><?= str_repeat('★', $champTitles) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($thirdMatch !== null): ?>
                        <?php
                        $tHomeCode = $thirdMatch['home']['code'];
                        $tAwayCode = $thirdMatch['away']['code'];
                        $tHomeName = $teamCatalog[$tHomeCode]['nameZh'] ?? $thirdMatch['home']['name'];
                        $tAwayName = $teamCatalog[$tAwayCode]['nameZh'] ?? $thirdMatch['away']['name'];
                        $tHomeFlag = $teamCatalog[$tHomeCode]['flag'] ?? null;
                        $tAwayFlag = $teamCatalog[$tAwayCode]['flag'] ?? null;
                        $tHomeWin = $thirdMatch['winnerSide'] === 'home';
                        $tAwayWin = $thirdMatch['winnerSide'] === 'away';
                        ?>
                        <a class="bc-third-card" href="<?= Html::encode($thirdMatch['detailUrl']) ?>">
                            <span class="bc-third-kicker">3RD PLACE · 季军战</span>
                            <div class="bc-third-row">
                                <span class="bc-t-team<?= $tHomeWin ? ' is-winner' : ($thirdMatch['winnerSide'] ? ' is-loser' : '') ?>">
                                    <?php if ($tHomeFlag): ?><img src="<?= Html::encode(Url::to('@web' . $tHomeFlag)) ?>" alt=""><?php endif; ?>
                                    <span><?= Html::encode($tHomeName) ?></span>
                                </span>
                                <strong class="bc-t-score"><?= $thirdMatch['score'] !== null ? Html::encode($thirdMatch['score']['home'] . ':' . $thirdMatch['score']['away']) : 'VS' ?></strong>
                                <span class="bc-t-team is-away<?= $tAwayWin ? ' is-winner' : ($thirdMatch['winnerSide'] ? ' is-loser' : '') ?>">
                                    <span><?= Html::encode($tAwayName) ?></span>
                                    <?php if ($tAwayFlag): ?><img src="<?= Html::encode(Url::to('@web' . $tAwayFlag)) ?>" alt=""><?php endif; ?>
                                </span>
                            </div>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- 右半区：半决赛 ← 8强 ← 16强 ← 32强 -->
                <?php foreach ($rightOrder as $colIdx => $stage): ?>
                    <div class="bracket-round is-right-wing"<?= $colIdx === 3 ? ' id="bracket-right-wing"' : '' ?> role="group" aria-labelledby="right-<?= $stage ?>">
                        <?php foreach ($layout['right'][$stage] as $match): ?>
                            <div class="bracket-node<?= isset($championPath[$match['key']]) ? ' edition-champion-node' : '' ?>" style="--bracket-center: <?= (int) $layout['positions'][$match['key']] ?>px">
                                <?= $this->render('_bracket-match', ['match' => $match, 'nodes' => $layout['nodes'], 'teamCatalog' => $teamCatalog, 'wing' => 'right']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- 演示数据或非完整 32 强回退视图 -->
    <div class="bracket-scroll" tabindex="0" aria-label="淘汰赛晋级树，可横向滚动">
        <span class="cb cb-tl" aria-hidden="true"></span>
        <span class="cb cb-tr" aria-hidden="true"></span>
        <span class="cb cb-bl" aria-hidden="true"></span>
        <span class="cb cb-br" aria-hidden="true"></span>
        <div class="bracket-board">
            <div class="bracket-headings">
                <?php foreach ($layout['columns'] as $stage => $round): ?>
                    <h2 id="round-<?= $stage ?>"><?= $round === [] ? Fixture::KNOCKOUT_ROUNDS[$stage] : Html::a(Fixture::KNOCKOUT_ROUNDS[$stage], '#first-' . $stage) ?></h2>
                <?php endforeach; ?>
            </div>
            <div class="bracket-body" style="--bracket-height: <?= (int) $layout['height'] ?>px">
                <svg class="bracket-lines" viewBox="0 0 1000 <?= (int) $layout['height'] ?>" preserveAspectRatio="none" aria-hidden="true">
                    <?php foreach ($layout['connections'] as $index => $path): ?>
                        <?php [$from, $to] = $layout['connectionNodes'][$index]; ?>
                        <path d="<?= $path ?>"<?= isset($championPath[$from], $championPath[$to]) ? ' class="edition-champion-line"' : '' ?> vector-effect="non-scaling-stroke" />
                    <?php endforeach; ?>
                </svg>
                <?php foreach ($layout['columns'] as $stage => $round): ?>
                    <div class="bracket-round" role="group" aria-labelledby="round-<?= $stage ?>">
                        <?php if ($round === []): ?><p class="bracket-pending">待确认</p><?php endif; ?>
                        <?php foreach ($round as $index => $match): ?>
                            <div class="bracket-node<?= isset($championPath[$match['key']]) ? ' edition-champion-node' : '' ?>"<?= $index === 0 ? ' id="first-' . $stage . '"' : '' ?> style="--bracket-center: <?= (int) $layout['positions'][$match['key']] ?>px">
                                <?= $this->render('_bracket-match', ['match' => $match, 'nodes' => $layout['nodes'], 'teamCatalog' => $teamCatalog, 'wing' => 'left']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php if ($layout['thirdPlace'] !== []): ?>
        <section class="bronze-round">
            <h2>季军赛</h2>
            <?php foreach ($layout['thirdPlace'] as $match): ?>
                <?= $this->render('_bracket-match', ['match' => $match, 'nodes' => $layout['nodes'], 'teamCatalog' => $teamCatalog, 'wing' => 'left']) ?>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
<?php endif; ?>
