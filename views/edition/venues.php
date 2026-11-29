<?php
/**
 * 用途：美加墨 16 座主办球场实景暗室摄影巡礼页（按美国、墨西哥、加拿大分国展示）。
 * 作者：星河工坊
 */

use app\models\Venue;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = '球场巡礼';
?>
<?= $this->render('../shared/_edition-heading', [
    'eyebrow' => 'SECTION 03 · 16 HOST STADIUMS · USA 11 · MEX 03 · CAN 02',
    'title' => $this->title,
    'description' => '从墨西哥城阿兹特克高原揭幕到纽约/新泽西大都会决赛，横跨北美三国 16 座世界级体育场的实景摄影巡礼。',
    'number' => $total,
    'label' => '主办球场',
]) ?>

<nav class="edition-tabs" aria-label="按主办国家查看">
    <?= Html::a('全部球场 (16)', ['edition/venues'], ['aria-current' => $country === null ? 'page' : null]) ?>
    <?php foreach (Venue::COUNTRIES as $code => $name): ?>
        <?= Html::a($name, ['edition/venues', 'country' => $code], ['aria-current' => $country === $code ? 'page' : null]) ?>
    <?php endforeach; ?>
</nav>

<?php if ($groups === []): ?><p class="edition-empty">暂无符合条件的球场。</p><?php endif; ?>

<?php foreach ($groups as $code => $entries): ?>
    <section class="edition-section">
        <div class="edition-section-title">
            <h2><?= Html::encode(Venue::COUNTRIES[$code] ?? '主办球场') ?></h2>
            <span class="in-num"><?= count($entries) ?> STADIUMS</span>
        </div>
        <div class="edition-gallery">
            <?php foreach ($entries as $entry): $venue = $entry['venue']; ?>
                <article class="ed-bracket-hover in-reveal">
                    <span class="cb cb-tl" aria-hidden="true"></span>
                    <span class="cb cb-tr" aria-hidden="true"></span>
                    <span class="cb cb-bl" aria-hidden="true"></span>
                    <span class="cb cb-br" aria-hidden="true"></span>
                    <a href="<?= Html::encode(Url::to(['edition/venue', 'id' => $venue->id])) ?>">
                        <?php if ($venue->image_path): ?>
                            <div class="edition-photo ed-photo-wrap">
                                <?= Html::img('@web' . $venue->image_path, ['alt' => $venue->displayName() . '实景', 'loading' => 'lazy']) ?>
                                <span class="in-photo-badge"><?= count($entry['fixtures']) ?> 场 · <?= (int) $entry['goals'] ?> 球</span>
                            </div>
                        <?php endif; ?>
                        <h3><?= Html::encode($venue->displayName()) ?> <span aria-hidden="true">↗</span></h3>
                    </a>
                    <p class="in-num"><?= Html::encode($venue->displayCity()) ?> · <?= Html::encode($venue->name) ?><?= $venue->capacity ? ' · ' . number_format((int) $venue->capacity) . ' 席' : '' ?></p>
                    <?php if ($venue->summary): ?>
                        <p><?= Html::encode($venue->summary) ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>
