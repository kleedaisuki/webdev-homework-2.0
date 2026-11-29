<?php
/**
 * 用途：世界杯项目经历、架构说明与四位成员完整分工成果页。
 * 作者：zhixiu-feng；星河工坊视觉重构
 */

use yii\helpers\Html;

$this->title = '项目经历';
$people = [];
foreach ($team ? $team->members : [] as $member) {
    if ($member->contribution_key !== null) {
        $people[$member->contribution_key] = $member;
    }
}
?>
<section class="project-page">
    <?= $this->render('../shared/_edition-heading', [
        'eyebrow' => 'XINGHE STUDIO · ARCHITECTURE & CONTRIBUTIONS',
        'title' => $this->title,
        'description' => '星河工坊四人基于 GitHub Issues (W01–W24) 协作完成 2026 美加墨世界杯专题站，涵盖数据库建模、前后台权限、MVC 三层路径与课程交付归档。',
        'back' => ['返回团队交付', ['team/index']],
        'number' => 12,
        'label' => '核心业务表',
    ]) ?>

    <section class="edition-section edition-split">
        <div>
            <div class="edition-section-title"><h2>系统架构与运行环境</h2></div>
            <p>PHP 8.2 / Yii2 Basic · MySQL 8.4 · 104 场官方赛果 · 12 张业务表</p>
        </div>
        <div>
            <p>全站前后台共享同一 MySQL 数据库：访客可浏览已发布赛事、检索国家队与主办球场、阅读统计图表并提交留言；管理员登录后可创建并发布演示赛果、原子维护团队与成员资料、审核留言并记录审阅人日志。</p>
            <div class="edition-actions">
                <?= Html::a('浏览世界杯专题 ↗', ['world-cup/index'], ['class' => 'edition-button']) ?>
                <?= Html::a('查看课程作业下载 ↗', ['download/index'], ['class' => 'edition-button edition-button-ghost']) ?>
            </div>
        </div>
    </section>

    <section class="edition-section" aria-labelledby="division-heading">
        <div class="edition-section-title">
            <h2 id="division-heading">成员分工明细</h2>
            <?= Html::a('查看 D1–D7 排期总表 ↗', ['team/index', '#' => 'division-matrix']) ?>
        </div>
        <div class="contribution-grid">
            <?php foreach ($portfolio as $key => $profile): $person = $people[$key] ?? null; ?>
                <article class="contribution-card">
                    <span class="cb cb-tl" aria-hidden="true"></span>
                    <span class="cb cb-tr" aria-hidden="true"></span>
                    <span class="cb cb-bl" aria-hidden="true"></span>
                    <span class="cb cb-br" aria-hidden="true"></span>
                    <div class="contribution-top">
                        <span><?= Html::encode($profile['number']) ?></span>
                        <strong><?= Html::encode($person ? $person->display_name : '成员' . $profile['number']) ?></strong>
                        <small><?= Html::encode($profile['student_id']) ?></small>
                    </div>
                    <h3><?= Html::encode($profile['role']) ?></h3>
                    <p><?= Html::encode($profile['summary']) ?></p>

                    <?php if (!empty($profile['issues'])): ?>
                        <div class="member-issues" aria-label="负责 W 任务">
                            <?php foreach ($profile['issues'] as $iss): ?>
                                <span title="<?= Html::encode($iss['day'] . ' · ' . $iss['title']) ?>"><?= Html::encode($iss['id'] . ' ' . $iss['day']) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <ul class="scope-list">
                        <?php foreach ($profile['scope'] as $scope): ?>
                            <li><?= Html::encode($scope) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <dl class="in-mvc-list">
                        <div><dt>数据表</dt><dd><?= Html::encode(implode('、', $profile['tables'])) ?></dd></div>
                        <div><dt>模型层</dt><dd><?= Html::encode($profile['mvc']['model']) ?></dd></div>
                        <div><dt>视图层</dt><dd><?= Html::encode($profile['mvc']['view']) ?></dd></div>
                        <div><dt>控制器</dt><dd><?= Html::encode($profile['mvc']['controller']) ?></dd></div>
                        <div><dt>交付物</dt><dd><?= Html::encode(implode('；', $profile['deliverables'])) ?></dd></div>
                    </dl>

                    <div class="contribution-works">
                        <h4>已实现成果与牵头交付物</h4>
                        <div class="work-links">
                            <?php foreach ($profile['works'] as $work): ?>
                                <?= Html::a(Html::encode($work['title']) . ' ↗', $work['url'], is_array($work['url']) ? [] : ['target' => '_blank', 'rel' => 'noopener noreferrer']) ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</section>
