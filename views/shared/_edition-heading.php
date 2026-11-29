<?php
/**
 * 用途：全站公开内页共用海报式章节头（几何切角色块、虚线网格、四角取景角标与可选 4 格 KPI 标尺）。
 * 作者：星河工坊
 */

use yii\helpers\Html;
?>
<header class="in-hero">
    <div class="in-hero-bg" aria-hidden="true">
        <span class="in-cf in-cf-a"></span>
        <span class="in-cf in-cf-b"></span>
        <div class="in-hero-gridlines"></div>
        <span class="ch" style="--x:14%;--y:22%">+</span>
        <span class="ch" style="--x:48%;--y:18%">+</span>
        <span class="ch" style="--x:84%;--y:26%">+</span>
        <span class="ch" style="--x:28%;--y:78%">+</span>
        <span class="ch" style="--x:76%;--y:82%">+</span>
    </div>

    <div class="in-hero-grid<?= isset($image) ? ' has-photo' : '' ?>">
        <div class="in-hero-copy">
            <?php if (isset($back)): ?>
                <?= Html::a('← ' . $back[0], $back[1], ['class' => 'in-back']) ?>
            <?php endif; ?>
            <?php if (!empty($eyebrow)): ?>
                <p class="in-hero-eyebrow"><span aria-hidden="true">╱</span> <?= Html::encode($eyebrow) ?> <span aria-hidden="true">╲</span></p>
            <?php endif; ?>
            <h1><?= Html::encode($title) ?></h1>
            <?php if (!empty($description)): ?>
                <p class="in-hero-desc"><?= nl2br(Html::encode($description), false) ?></p>
            <?php endif; ?>
        </div>

        <?php if (isset($image)): ?>
            <div class="in-hero-frame ed-bracket-hover">
                <span class="cb cb-tl" aria-hidden="true"></span>
                <span class="cb cb-tr" aria-hidden="true"></span>
                <span class="cb cb-bl" aria-hidden="true"></span>
                <span class="cb cb-br" aria-hidden="true"></span>
                <div class="ed-photo-wrap">
                    <?= Html::img('@web' . $image, ['alt' => $imageAlt ?? '']) ?>
                </div>
            </div>
        <?php elseif (isset($number)): ?>
            <div class="in-hero-stat ed-bracket-hover">
                <span class="cb cb-tl" aria-hidden="true"></span>
                <span class="cb cb-tr" aria-hidden="true"></span>
                <span class="cb cb-bl" aria-hidden="true"></span>
                <span class="cb cb-br" aria-hidden="true"></span>
                <strong class="edition-number"><?= Html::encode($number) ?></strong>
                <span><?= Html::encode($label ?? '') ?></span>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($kpis)): ?>
        <dl class="in-hero-kpis">
            <?php foreach ($kpis as $kpi): ?>
                <div class="in-hero-kpi">
                    <dt><?= Html::encode($kpi['tag']) ?></dt>
                    <dd><?= Html::encode($kpi['value']) ?></dd>
                    <?php if (!empty($kpi['desc'])): ?>
                        <small><?= Html::encode($kpi['desc']) ?></small>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </dl>
    <?php endif; ?>
</header>
