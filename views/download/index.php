<?php
/**
 * 用途：课程团队交付物与个人作业 ZIP 独立下载页（W13 / W16）。
 * 作者：星河工坊
 */

$this->title = '作业下载';
$teamCount = isset($sections['team'][1]) ? count($sections['team'][1]) : 0;
$personalCount = isset($sections['personal'][1]) ? count($sections['personal'][1]) : 0;
?>
<div class="downloads-page">
    <?= $this->render('../shared/_edition-heading', [
        'eyebrow' => 'SECTION 06 · COURSEWORK REPOSITORY',
        'title' => $this->title,
        'description' => '统一归档《互联网数据库开发》六项团队 PDF 文档（W03 / W14 / W15 / W19 / W20 / W22）与成员个人作业 ZIP 压缩包。',
        'back' => ['返回团队交付', ['team/index']],
        'number' => $teamCount + $personalCount,
        'label' => '可下载文件总数',
    ]) ?>

    <section class="edition-section">
        <?= $this->render('_files', ['sections' => $sections]) ?>
    </section>
</div>
