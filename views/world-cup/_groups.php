<?php
/**
 * 用途：A-L 小组实时积分榜与交叉对阵矩阵视图。
 * 作者：孙锘梵（2410868，成员3）；星河工坊视觉重构
 */

use yii\helpers\Html;

$outcomes = ['win' => '胜', 'draw' => '平', 'loss' => '负'];
$reverse = ['win' => 'loss', 'draw' => 'draw', 'loss' => 'win'];
?>
<div class="group-legend" aria-label="赛果图例">
    <?php foreach ($outcomes as $key => $label): ?>
        <span class="is-<?= $key ?>"><?= $label ?></span>
    <?php endforeach; ?>
</div>
<div class="group-grid">
    <?php foreach ($matches as $group): ?>
        <?php
        $teams = $pairs = [];
        $heading = $group['name'] === null ? '未分组' : $group['name'] . ' 组';
        foreach ($group['matches'] as $match) {
            $home = $match['home']['code'];
            $away = $match['away']['code'];
            $teams[$home] = $match['home']['name'];
            $teams[$away] = $match['away']['name'];
            $score = $match['score'];
            $outcome = $match['homeOutcome'];
            $pairs[$home][$away][] = [$match['detailUrl'], $score === null ? '—' : $score['home'] . '–' . $score['away'], $outcome];
            $pairs[$away][$home][] = [$match['detailUrl'], $score === null ? '—' : $score['away'] . '–' . $score['home'], $outcome === null ? null : $reverse[$outcome]];
        }
        ksort($teams);
        ?>
        <section class="group-board ed-bracket-hover"<?= $group['name'] !== null ? ' id="group-' . Html::encode($group['name']) . '"' : '' ?>>
            <span class="cb cb-tl" aria-hidden="true"></span>
            <span class="cb cb-tr" aria-hidden="true"></span>
            <span class="cb cb-bl" aria-hidden="true"></span>
            <span class="cb cb-br" aria-hidden="true"></span>
            <h2><?= Html::encode($heading) ?></h2>
            <?php if (isset($standings[$group['name']])): ?>
                <table class="edition-standings" aria-label="<?= Html::encode($heading . '积分榜') ?>">
                    <thead><tr><th scope="col">球队</th><th scope="col">赛</th><th scope="col">胜</th><th scope="col">平</th><th scope="col">负</th><th scope="col">净胜</th><th scope="col">积分</th></tr></thead>
                    <tbody>
                        <?php foreach ($standings[$group['name']] as $entry): $record = $entry['groupRecord']; ?>
                            <tr>
                                <th scope="row">
                                    <?= Html::a(
                                        ($entry['team']->flagUrl() ? Html::img('@web' . $entry['team']->flagUrl(), ['alt' => '', 'width' => 20, 'height' => 14, 'loading' => 'lazy']) : '')
                                        . Html::encode($entry['team']->displayName()),
                                        ['/edition/team', 'code' => $entry['team']->code]
                                    ) ?>
                                    <?php if ($entry['qualified']): ?><small class="edition-qualified">晋级</small><?php endif; ?>
                                </th>
                                <td><?= $record['played'] ?></td><td><?= $record['wins'] ?></td><td><?= $record['draws'] ?></td><td><?= $record['losses'] ?></td>
                                <td><?= $record['goalsFor'] - $record['goalsAgainst'] ?></td><td><strong><?= $record['wins'] * 3 + $record['draws'] ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <details class="edition-group-matrix"><summary>展开对阵交叉矩阵 ▾</summary>
            <?php endif; ?>
            <table class="group-matrix" aria-label="<?= Html::encode($heading . '对阵') ?>">
                <thead><tr>
                    <td></td>
                    <?php foreach ($teams as $code => $team): ?>
                        <th scope="col" title="<?= Html::encode($team) ?>"><?= Html::encode($code) ?></th>
                    <?php endforeach; ?>
                </tr></thead>
                <tbody>
                <?php foreach ($teams as $row => $team): ?>
                    <tr>
                        <th scope="row" title="<?= Html::encode($team) ?>"><?= Html::encode($row) ?></th>
                        <?php foreach ($teams as $column => $opponent): ?>
                            <td<?= $row === $column ? ' class="is-diagonal"' : '' ?>>
                                <?php foreach ($pairs[$row][$column] ?? [] as [$url, $scoreText, $outcome]): ?>
                                    <?= Html::a(Html::encode($scoreText), $url, [
                                        'class' => 'matrix-result is-' . ($outcome ?? 'scheduled'),
                                        'aria-label' => $team . ' 对 ' . $opponent . '：' . ($outcome === null ? '未开赛' : $scoreText . '，' . $outcomes[$outcome]),
                                    ]) ?>
                                <?php endforeach; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (isset($standings[$group['name']])): ?></details><?php endif; ?>
        </section>
    <?php endforeach; ?>
</div>
