<?php
/**
 * 用途：课设成员简介、个人六项 W 任务详单、MVC 文件路径与公开链接详情页。
 * 作者：zhixiu-feng；星河工坊视觉重构
 */

use yii\helpers\Html;

/** @var app\models\ProjectMember $member */
$this->title = $member->display_name;
$c = $member->contribution;
$num = $c['number'] ?? '00';
$links = array_filter($member->links, static function ($link) {
    return $link->isPublicUrl();
});
?>
<article class="team-page team-member-page profile-<?= Html::encode($num) ?>">
    <?= $this->render('../shared/_edition-heading', [
        'eyebrow' => 'MEMBER PROFILE · ' . ($c['student_id'] ?? $num),
        'title' => $member->display_name,
        'description' => $member->role,
        'back' => ['返回我们的团队', ['team/index']],
        'image' => $member->avatar_path ?: ($c['avatar'] ?? null),
        'imageAlt' => $member->display_name,
    ]) ?>

    <?php if ($member->bio !== ''): ?>
        <section class="edition-section">
            <div class="edition-section-title"><h2>个人简介</h2></div>
            <div class="team-bio"><?= nl2br(Html::encode($member->bio), false) ?></div>
        </section>
    <?php endif; ?>

    <?php if ($c !== null): ?>
        <section class="edition-section member-contribution" aria-labelledby="contribution-heading">
            <div class="edition-section-title">
                <h2 id="contribution-heading">我的项目分工与 W 任务清单</h2>
                <span class="in-num">共 <?= count($c['issues'] ?? []) ?> 项工作单</span>
            </div>

            <?php if (!empty($c['issues'])): ?>
                <div class="in-issue-list">
                    <?php foreach ($c['issues'] as $iss): ?>
                        <div class="in-issue-card">
                            <div class="in-issue-top">
                                <span class="in-issue-id"><?= Html::encode($iss['id']) ?></span>
                                <span class="in-issue-day"><?= Html::encode($iss['day']) ?></span>
                            </div>
                            <h4><?= Html::encode($iss['title']) ?></h4>
                            <p>改动边界：<?= Html::encode($iss['scope']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="edition-split" style="margin-top: 28px;">
                <div>
                    <h3>负责业务表与交付物</h3>
                    <ul class="scope-list">
                        <?php foreach ($c['scope'] as $scope): ?>
                            <li><?= Html::encode($scope) ?></li>
                        <?php endforeach; ?>
                        <?php foreach ($c['deliverables'] ?? [] as $del): ?>
                            <li>交付：<?= Html::encode($del) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h3>负责数据表与代码路径</h3>
                    <dl class="in-mvc-list">
                        <?php if (!empty($c['tables'])): ?>
                            <div><dt>数据表</dt><dd><?= Html::encode(implode('、', $c['tables'])) ?></dd></div>
                        <?php endif; ?>
                        <div><dt>模型层</dt><dd><?= Html::encode($c['mvc']['model'] ?? '') ?></dd></div>
                        <div><dt>视图层</dt><dd><?= Html::encode($c['mvc']['view'] ?? '') ?></dd></div>
                        <div><dt>控制器</dt><dd><?= Html::encode($c['mvc']['controller'] ?? '') ?></dd></div>
                    </dl>
                    <div class="work-links" style="margin-top: 16px;">
                        <?php foreach ($c['works'] as $work): ?>
                            <?= Html::a(Html::encode($work['title']) . ' ↗', $work['url'], is_array($work['url']) ? [] : ['target' => '_blank', 'rel' => 'noopener noreferrer']) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($links !== []): ?>
        <section class="edition-section">
            <div class="edition-section-title"><h2>个人公开链接</h2></div>
            <nav class="team-member-links" aria-label="成员公开链接">
                <?php foreach ($links as $link): ?>
                    <?= Html::a(Html::encode($link->title) . ' ↗', $link->url, [
                        'target' => '_blank',
                        'rel' => 'noopener noreferrer',
                    ]) ?>
                <?php endforeach; ?>
            </nav>
        </section>
    <?php endif; ?>
</article>
