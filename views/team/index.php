<?php
/**
 * 用途：课设团队主页（星河工坊）与本团队成员详情（含真实分工、一周排期、MVC 成果与作业下载）。
 * 作者：zhixiu-feng；星河工坊视觉重构
 */

use yii\helpers\Html;

/** @var app\models\ProjectTeam $team */
$this->title = '团队交付';
$portfolio = require dirname(__DIR__, 2) . '/config/portfolio.php';
$schedule = require dirname(__DIR__, 2) . '/config/schedule.php';
$resourceLinks = array_filter($team->resourceLinks, static function ($link) { return $link->isPublicUrl(); });
$allNamesArePlaceholders = $team->members !== [] && array_reduce($team->members, static function ($all, $member) {
    return $all && (bool) preg_match('/^成员[一二三四]$/u', $member->display_name);
}, true);
$teamFilesCount = isset($downloadSections['team'][1]) ? count($downloadSections['team'][1]) : 0;
$personalFilesCount = isset($downloadSections['personal'][1]) ? count($downloadSections['personal'][1]) : 0;
?>
<section class="team-page">
    <?= $this->render('../shared/_edition-heading', [
        'eyebrow' => 'SECTION 06 · XINGHE STUDIO · TEAM & DELIVERABLES',
        'title' => $team->name,
        'description' => $team->summary,
        'number' => count($team->members),
        'label' => '项目核心成员',
        'kpis' => [
            ['tag' => '01 / MEMBERS', 'value' => count($team->members), 'desc' => '人团队协作分工'],
            ['tag' => '02 / ISSUES', 'value' => 24, 'desc' => 'W01–W24 独立开发单'],
            ['tag' => '03 / TABLES', 'value' => 12, 'desc' => '核心业务数据表'],
            ['tag' => '04 / ARCHIVES', 'value' => $teamFilesCount + $personalFilesCount, 'desc' => '份团队与个人课程作业'],
        ],
    ]) ?>

    <nav class="edition-tabs" aria-label="团队与交付">
        <?= Html::a('成员与个人分工', '#members-heading', ['aria-current' => 'page']) ?>
        <?= Html::a('D1–D7 一周排期矩阵', '#division-matrix') ?>
        <?= Html::a('技术架构与外链', '#project-technology') ?>
        <?= Html::a('课程作业下载', '#coursework') ?>
    </nav>

    <section class="team-section edition-section" aria-labelledby="members-heading">
        <div class="edition-section-title">
            <h2 id="members-heading">团队成员与核心分工</h2>
            <span class="in-num">4 位成员 · 24 项工作单</span>
        </div>
        <?php if ($team->members === []): ?>
            <p class="team-empty">暂无成员资料。</p>
        <?php else: ?>
            <ul class="team-grid">
                <?php foreach ($team->members as $member): ?>
                    <?php
                    $c = $member->contribution;
                    $num = $c['number'] ?? '00';
                    $avatar = $member->avatar_path ?: ($c['avatar'] ?? null);
                    ?>
                    <li class="team-card profile-<?= Html::encode($num) ?> ed-bracket-hover in-reveal">
                        <span class="cb cb-tl" aria-hidden="true"></span>
                        <span class="cb cb-tr" aria-hidden="true"></span>
                        <span class="cb cb-bl" aria-hidden="true"></span>
                        <span class="cb cb-br" aria-hidden="true"></span>
                        <div class="member-portrait ed-photo-wrap">
                            <?php if ($avatar): ?><?= Html::img('@web' . $avatar, ['alt' => Html::encode($member->display_name), 'loading' => 'lazy']) ?><?php endif; ?>
                            <span class="portrait-number" aria-hidden="true"><?= Html::encode($num) ?></span>
                        </div>
                        <div class="member-copy">
                            <h3><?= Html::encode($member->display_name) ?></h3>
                            <?php if (!empty($c['student_id'])): ?>
                                <span class="member-sid">学号 <?= Html::encode($c['student_id']) ?></span>
                            <?php endif; ?>
                            <p class="team-role"><?= Html::encode($member->role) ?></p>
                            <?php if (!empty($c['issues'])): ?>
                                <div class="member-issues" aria-label="负责工作单">
                                    <?php foreach ($c['issues'] as $iss): ?>
                                        <span title="<?= Html::encode($iss['day'] . ' · ' . $iss['title']) ?>"><?= Html::encode($iss['id']) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($c['tables'])): ?>
                                <p class="member-tables-line">核心表：<code><?= Html::encode(implode(' / ', $c['tables'])) ?></code></p>
                            <?php endif; ?>
                            <?= Html::a('查看个人分工与 MVC 详情 ↗', ['team/member', 'id' => $member->id], [
                                'class' => 'team-detail-link',
                                'aria-label' => '了解' . $member->display_name,
                            ]) ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="in-schedule-band" id="division-matrix">
        <div class="edition-section-title">
            <h2>D1–D7 一周开发排期与分工矩阵</h2>
            <span class="in-num">一人一单 · 独立分支合并</span>
        </div>
        <div class="in-schedule-wrap">
            <table class="in-schedule-table" aria-label="D1至D7成员排期矩阵">
                <thead>
                    <tr>
                        <th scope="col">迭代日</th>
                        <th scope="col">迭代目标</th>
                        <th scope="col">王子楸 · 2412712</th>
                        <th scope="col">王艺霖 · 2410824</th>
                        <th scope="col">孙锘梵 · 2410868</th>
                        <th scope="col">郭嘉睿 · 2413174</th>
                        <th scope="col">当天合入与验收</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedule as $row): ?>
                        <tr>
                            <td class="in-schedule-day"><?= Html::encode($row['day']) ?></td>
                            <td><strong><?= Html::encode($row['goal']) ?></strong></td>
                            <?php foreach (['member-1', 'member-2', 'member-3', 'member-4'] as $mKey): ?>
                                <td class="in-schedule-cell">
                                    <?php
                                    $cellText = $row['cells'][$mKey] ?? '';
                                    $parts = explode(' / ', $cellText, 2);
                                    ?>
                                    <strong><?= Html::encode($parts[0]) ?></strong>
                                    <?php if (isset($parts[1])): ?><br><?= Html::encode($parts[1]) ?><?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <td><?= Html::encode($row['milestone']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="in-mvc-grid">
            <?php foreach ($portfolio as $profile): ?>
                <article class="contribution-card ed-bracket-hover in-reveal">
                    <span class="cb cb-tl" aria-hidden="true"></span>
                    <span class="cb cb-br" aria-hidden="true"></span>
                    <div class="contribution-top">
                        <span><?= Html::encode($profile['number']) ?></span>
                        <strong><?= Html::encode($profile['name']) ?></strong>
                        <small><?= Html::encode($profile['student_id']) ?></small>
                    </div>
                    <h3><?= Html::encode($profile['role']) ?></h3>
                    <dl class="in-mvc-list">
                        <div><dt>数据表</dt><dd><?= Html::encode(implode('、', $profile['tables'])) ?></dd></div>
                        <div><dt>模型层</dt><dd><?= Html::encode($profile['mvc']['model']) ?></dd></div>
                        <div><dt>视图层</dt><dd><?= Html::encode($profile['mvc']['view']) ?></dd></div>
                        <div><dt>控制器</dt><dd><?= Html::encode($profile['mvc']['controller']) ?></dd></div>
                        <div><dt>交付物</dt><dd><?= Html::encode(implode('；', $profile['deliverables'])) ?></dd></div>
                    </dl>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="edition-section edition-split" id="project-technology">
        <div>
            <div class="edition-section-title"><h2>项目技术与数据契约</h2></div>
            <p>PHP 8.2 / Yii2 Basic · MySQL 8.4 · 原生零外部依赖前端</p>
        </div>
        <div>
            <p>12 张业务数据表完全驱动前后台内容读写。前台聚焦 104 场官方赛果、48 支代表队档案、16 座北美主办球场与实时统计；后台提供管理员认证、演示赛果草稿/发布/录分、团队资料原子编辑器与球迷留言审核留痕。</p>
            <?= Html::a('查看四位成员完整分工与成果 ↗', ['site/project'], ['class' => 'edition-button']) ?>
        </div>
    </section>

    <?php if ($resourceLinks !== []): ?>
        <section class="edition-section team-resources" aria-labelledby="team-resources-title">
            <div class="edition-section-title">
                <h2 id="team-resources-title">团队公开资源</h2>
            </div>
            <div class="resource-link-list">
                <?php foreach ($resourceLinks as $resource): ?>
                    <?= Html::a(Html::encode($resource->title) . ' ↗', $resource->url, ['target' => '_blank', 'rel' => 'noopener noreferrer']) ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($allNamesArePlaceholders): ?><p>成员姓名暂为占位，分工按项目实际安排展示。</p><?php endif; ?>

    <section class="edition-section" id="coursework">
        <div class="edition-section-title">
            <h2>课程作业交付中心</h2>
            <?= Html::a('打开独立下载页 ↗', ['/download/index']) ?>
        </div>
        <?= $this->render('../download/_files', ['sections' => $downloadSections]) ?>
    </section>
</section>
