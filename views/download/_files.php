<?php
/**
 * 用途：课程团队作业 PDF 与个人作业 ZIP 分栏下载列表片段。
 * 作者：星河工坊
 */

use yii\helpers\Html;
?>
<div class="edition-downloads">
    <?php foreach ($sections as $category => [$label, $filenames]): ?>
        <section class="ed-bracket-hover" aria-labelledby="downloads-<?= Html::encode($category) ?>">
            <span class="cb cb-tl" aria-hidden="true"></span>
            <span class="cb cb-br" aria-hidden="true"></span>
            <h3 id="downloads-<?= Html::encode($category) ?>"><?= Html::encode($label) ?>（<?= count($filenames) ?>）</h3>
            <?php if ($filenames === []): ?>
                <p>暂无可下载的<?= Html::encode($label) ?>。</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($filenames as $filename): ?>
                        <li>
                            <?= Html::a(
                                '<span>' . Html::encode($filename) . '</span><span class="in-num">DOWNLOAD ↓</span>',
                                ['/download/file', 'category' => $category, 'filename' => $filename]
                            ) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</div>
