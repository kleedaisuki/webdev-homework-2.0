<?php
/**
 * 用途：横向渐进比例条形统计卡片片段（支持图标与可点击实体跳转）。
 * 作者：星河工坊
 */

use yii\helpers\Html;

$maximum = max([1, ...array_column($rows, 'value')]);
?>
<section class="edition-chart ed-bracket-hover in-reveal">
    <span class="cb cb-tl" aria-hidden="true"></span>
    <span class="cb cb-br" aria-hidden="true"></span>
    <h3><?= Html::encode($title) ?></h3>
    <?php if (!empty($subtitle)): ?>
        <p class="edition-chart-sub"><?= Html::encode($subtitle) ?></p>
    <?php endif; ?>
    <ul>
        <?php foreach ($rows as $row): ?>
            <?php $pct = round(((float) $row['value'] / $maximum) * 100, 1); ?>
            <li>
                <span>
                    <?php
                    $inner = (!empty($row['flag']) ? Html::img('@web' . $row['flag'], ['alt' => '', 'width' => 22, 'height' => 15, 'loading' => 'lazy']) : '')
                        . Html::encode($row['label']);
                    ?>
                    <?= isset($row['url']) ? Html::a($inner, $row['url']) : $inner ?>
                </span>
                <strong class="in-num"><?= Html::encode($row['display'] ?? $row['value']) ?></strong>
                <span class="edition-chart-track" aria-hidden="true">
                    <span data-bar-width="<?= $pct ?>%" style="width: <?= $pct ?>%"></span>
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
