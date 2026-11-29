<?php
/**
 * 用途：小组积分与淘汰赛晋级树视图容器。
 * 作者：孙锘梵（2410868，成员3）；星河工坊视觉重构
 */

use yii\helpers\Html;

?>
<section class="wc-page wc-draw">
    <?= $this->render('../shared/_edition-heading', [
        'eyebrow' => $viewName === 'groups' ? 'SECTION 01 · GROUP STANDINGS A–L' : 'SECTION 01 · KNOCKOUT BRACKET',
        'title' => $this->title,
        'description' => $viewName === 'groups'
            ? '查看 12 个小组实时积分榜、出线球队与逐场交叉对阵矩阵。'
            : '从 32 强一路推进至纽约/新泽西决赛，支持一键点亮最终冠军之路。',
        'number' => $viewName === 'groups' ? 12 : 32,
        'label' => $viewName === 'groups' ? '分组积分榜' : '淘汰赛总场次',
    ]) ?>
    <?= $this->render('_match-nav', ['active' => $viewName]) ?>

    <?php if ($hasDemo || $source === 'demo'): ?>
        <nav class="draw-switch" aria-label="赛事来源">
            <?= Html::a('官方赛果', ['world-cup/draw', 'view' => $viewName], ['aria-current' => $source === 'official' ? 'page' : null]) ?>
            <?= Html::a('课堂演示', ['world-cup/draw', 'view' => $viewName, 'source' => 'demo'], ['aria-current' => $source === 'demo' ? 'page' : null]) ?>
        </nav>
    <?php endif; ?>

    <?php if ($matches === []): ?>
        <p class="wc-empty">对阵待确认</p>
    <?php else: ?>
        <?= $viewName === 'groups'
            ? $this->render('_groups', ['matches' => $matches, 'standings' => $standings])
            : $this->render('_bracket', ['matches' => $matches, 'championOnly' => $championOnly, 'source' => $source, 'teamCatalog' => $teamCatalog ?? []]) ?>
    <?php endif; ?>
</section>
