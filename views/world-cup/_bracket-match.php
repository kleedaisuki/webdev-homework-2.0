<?php
/**
 * 用途：淘汰赛单场晋级卡片片段，支持国旗 + 中文队名、胜亮负暗对比以及顶栏加时/点球标记（零重叠）。
 * 作者：孙锘梵（2410868，成员3）；星河工坊双翼对称重构
 */

use yii\helpers\Html;

$teamCatalog = $teamCatalog ?? [];
$wing = $wing ?? 'left';

$dateText = '';
if (!empty($match['kickoffAt'])) {
    try {
        $dt = (new \DateTimeImmutable($match['kickoffAt'], new \DateTimeZone('UTC')))
            ->setTimezone(new \DateTimeZone('Asia/Shanghai'));
        $dateText = $dt->format('m.d');
    } catch (\Throwable $e) {
        $dateText = '';
    }
}

$sourceText = [];
$unresolvedSource = false;
foreach (['home', 'away'] as $side) {
    $source = $match[$side . 'Source'] ?? null;
    if ($source === null) {
        continue;
    }
    $previous = $nodes[$source['nodeId']] ?? null;
    $unresolvedSource = $unresolvedSource || $previous === null;
    $homeZh = $teamCatalog[$match[$side]['code']]['nameZh'] ?? $match[$side]['name'];
    $sourceText[] = $homeZh . '：' . ($previous === null ? '上轮待确认' : (
        ($teamCatalog[$previous['home']['code']]['nameZh'] ?? $previous['home']['name'])
        . ' 对 '
        . ($teamCatalog[$previous['away']['code']]['nameZh'] ?? $previous['away']['name'])
        . '的' . ($source['outcome'] === 'loser' ? '负方' : '胜方')
    ));
}

$homeDisplay = $teamCatalog[$match['home']['code']]['nameZh'] ?? $match['home']['name'];
$awayDisplay = $teamCatalog[$match['away']['code']]['nameZh'] ?? $match['away']['name'];

$label = $homeDisplay . ' 对 ' . $awayDisplay;
$label .= $match['score'] === null ? '，未开赛' : '，' . implode(' 比 ', $match['score']);
$badgeText = '';
if (($match['decidedBy'] ?? null) === 'penalties' && !empty($match['penalties'])) {
    $badgeText = '点球 ' . implode('-', $match['penalties']);
    $label .= '，点球 ' . implode(' 比 ', $match['penalties']);
} elseif (($match['decidedBy'] ?? null) === 'extra-time') {
    $badgeText = '加时';
    $label .= '，加时';
} elseif ($match['winnerSide'] === null && $match['score'] !== null) {
    $badgeText = '胜者待确认';
    $label .= '，胜者待确认';
} elseif ($unresolvedSource) {
    $badgeText = '上轮待确认';
}
if ($match['winnerSide'] !== null) {
    $winCode = $match[$match['winnerSide']]['code'];
    $label .= '，' . ($teamCatalog[$winCode]['nameZh'] ?? $match[$match['winnerSide']]['name']) . '胜出';
}
if ($sourceText !== []) {
    $label .= '。' . implode('；', $sourceText);
}
?>
<?= Html::beginTag('a', [
    'href' => $match['detailUrl'],
    'class' => 'bracket-match' . ($wing === 'right' ? ' is-right-wing' : ''),
    'aria-label' => $label,
    'title' => $label,
]) ?>
    <span class="bm-meta">
        <span class="bm-date"><?= Html::encode($dateText ?: '2026') ?></span>
        <?php if ($badgeText !== ''): ?>
            <em class="bm-badge"><?= Html::encode($badgeText) ?></em>
        <?php endif; ?>
    </span>
    <?php foreach (['home', 'away'] as $side): ?>
        <?php
        $code = $match[$side]['code'];
        $meta = $teamCatalog[$code] ?? null;
        $nameZh = $meta['nameZh'] ?? $match[$side]['name'];
        $flag = $meta['flag'] ?? null;
        $isWinner = $match['winnerSide'] === $side;
        $isLoser = $match['winnerSide'] !== null && !$isWinner;
        ?>
        <span class="bracket-team<?= $isWinner ? ' is-winner' : ($isLoser ? ' is-loser' : '') ?>">
            <span class="bt-identity">
                <?php if ($flag): ?>
                    <?= Html::img('@web' . $flag, ['alt' => '', 'class' => 'bt-flag', 'loading' => 'lazy']) ?>
                <?php endif; ?>
                <span class="bt-name"><?= Html::encode($nameZh) ?></span>
            </span>
            <span class="bracket-score"><?= $match['score'][$side] ?? '—' ?></span>
        </span>
    <?php endforeach; ?>
<?= Html::endTag('a') ?>
