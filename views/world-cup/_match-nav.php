<?php

use yii\helpers\Html;

$tabs = [
    'list' => ['赛程列表', ['world-cup/index']],
    'groups' => ['小组赛', ['world-cup/draw', 'view' => 'groups']],
    'bracket' => ['淘汰赛树', ['world-cup/draw', 'view' => 'bracket']],
];
?>
<nav class="edition-tabs" aria-label="赛事视图">
    <?php foreach ($tabs as $mode => [$label, $route]): ?>
        <?= Html::a($label, $route, ['aria-current' => $active === $mode ? 'page' : null]) ?>
    <?php endforeach; ?>
</nav>
