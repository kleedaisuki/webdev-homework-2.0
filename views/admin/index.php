<?php
/**
 * 用途：展示当前管理员身份、实时工作台核心计数与前后台核对入口。
 * 作者：Clash727（W05 / W17）；星河工坊视觉重构
 */

use yii\helpers\Html;

$this->title = '管理工作台';
?>
<section class="admin-page">
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">ADMIN WORKBENCH · XINGHE STUDIO</p>
            <h1>管理工作台</h1>
            <p class="intro">当前登录管理员：<?= Html::encode(Yii::$app->user->identity->display_name) ?></p>
        </div>
    </header>

    <dl class="adm-metrics-ruler" aria-label="后台实时统计">
        <div class="adm-metric-cell">
            <dt class="adm-metric-idx">01 / OFFICIAL</dt>
            <dd class="adm-metric-val"><?= (int) ($officialCount ?? 104) ?></dd>
            <span class="adm-metric-label">已发布官方赛程</span>
        </div>
        <div class="adm-metric-cell">
            <dt class="adm-metric-idx">02 / DEMO FIXTURES</dt>
            <dd class="adm-metric-val"><?= (int) ($demoCount ?? 1) ?></dd>
            <span class="adm-metric-label">演示赛程与草稿</span>
        </div>
        <div class="adm-metric-cell">
            <dt class="adm-metric-idx">03 / PENDING REVIEW</dt>
            <dd class="adm-metric-val"><?= (int) ($pendingMessagesCount ?? 0) ?></dd>
            <span class="adm-metric-label">待审核球迷留言</span>
        </div>
        <div class="adm-metric-cell">
            <dt class="adm-metric-idx">04 / HIGHLIGHTS</dt>
            <dd class="adm-metric-val"><?= (int) ($highlightCount ?? 10) ?></dd>
            <span class="adm-metric-label">已发布精选时刻</span>
        </div>
    </dl>

    <div class="admin-entry-list">
        <article class="adm-entry-card ed-bracket-hover">
            <span class="cb cb-tl" aria-hidden="true"></span>
            <span class="cb cb-br" aria-hidden="true"></span>
            <h2>赛事与演示赛果</h2>
            <p>创建课堂演示赛程草稿、独立发布赛程并录入比分；官方 104 场赛果保持只读。</p>
            <?= Html::a('赛事管理 <span aria-hidden="true">↗</span>', ['admin-fixture/index'], ['class' => 'primary-link']) ?>
        </article>
        <article class="adm-entry-card ed-bracket-hover">
            <span class="cb cb-tl" aria-hidden="true"></span>
            <span class="cb cb-br" aria-hidden="true"></span>
            <h2>团队与成员资料</h2>
            <p>维护「星河工坊」简介、团队资源链接及四位成员个人资料与公开外链。</p>
            <?= Html::a('团队资料管理 <span aria-hidden="true">↗</span>', ['admin-team/update'], ['class' => 'primary-link']) ?>
        </article>
        <article class="adm-entry-card ed-bracket-hover">
            <span class="cb cb-tl" aria-hidden="true"></span>
            <span class="cb cb-br" aria-hidden="true"></span>
            <h2>球迷留言审核</h2>
            <p>审批或拒绝待审留言并记录内部备注，所有操作同步写入 guest_review 留痕表。</p>
            <?= Html::a('留言审核 <span aria-hidden="true">↗</span>', ['admin-guestbook/index'], ['class' => 'primary-link']) ?>
        </article>
    </div>

    <nav class="admin-public-links" aria-label="公开页面核对">
        <span class="admin-public-label">公开页核对</span>
        <?= Html::a('世界杯首页', ['site/index'], ['class' => 'text-link']) ?>
        <?= Html::a('公开赛程与赛果', ['world-cup/index'], ['class' => 'text-link']) ?>
        <?= Html::a('查看公开团队页', ['team/index'], ['class' => 'text-link']) ?>
        <?= Html::a('公开留言', ['guestbook/index'], ['class' => 'text-link']) ?>
        <?= Html::a('作业下载', ['download/index'], ['class' => 'text-link']) ?>
    </nav>
</section>
