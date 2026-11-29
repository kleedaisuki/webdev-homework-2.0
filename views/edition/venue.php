<?php
/**
 * 用途：单座主办球场实景档案与承办比赛日程详情页。
 * 作者：星河工坊
 */

use yii\helpers\Html;

$venue = $entry['venue'];
$this->title = $venue->displayName();
?>
<?= $this->render('../shared/_edition-heading', [
    'eyebrow' => 'HOST VENUE · ' . $venue->countryLabel(),
    'title' => $this->title,
    'description' => $venue->countryLabel() . ' · ' . $venue->displayCity() . ' · ' . $venue->name,
    'back' => ['返回球场巡礼', ['edition/venues']],
    'image' => $venue->image_path,
    'imageAlt' => $this->title . '实景',
]) ?>

<section class="edition-section edition-split">
    <div>
        <div class="edition-section-title"><h2>球场档案</h2></div>
        <?php if ($venue->summary): ?><p><?= Html::encode($venue->summary) ?></p><?php endif; ?>
        <p>英文全称：<?= Html::encode($venue->name) ?><?php if ($venue->image_credit): ?> · 影像来源：<?= Html::encode($venue->image_credit) ?><?php endif; ?></p>
    </div>
    <div>
        <div class="edition-section-title"><h2>本届承办统计</h2><span class="in-num">TELEMETRY</span></div>
        <dl class="edition-metrics">
            <?php if ($venue->capacity): ?><div><dt>观众席位</dt><dd class="edition-number"><?= number_format((int) $venue->capacity) ?></dd></div><?php endif; ?>
            <div><dt>办赛场次</dt><dd class="edition-number"><?= count($entry['fixtures']) ?></dd></div>
            <div><dt>总进球</dt><dd class="edition-number"><?= (int) $entry['goals'] ?></dd></div>
            <div><dt>场均进球</dt><dd class="edition-number"><?= $entry['played'] ? number_format($entry['goals'] / $entry['played'], 2) : '—' ?></dd></div>
        </dl>
    </div>
</section>

<section class="edition-section">
    <div class="edition-section-title">
        <h2>承办比赛日程</h2>
        <span class="in-num"><?= count($entry['fixtures']) ?> MATCHES</span>
    </div>
    <?= $this->render('../shared/_edition-fixtures', ['fixtures' => $entry['fixtures']]) ?>
</section>
