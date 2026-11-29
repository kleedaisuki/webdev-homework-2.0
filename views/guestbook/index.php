<?php
/**
 * 用途：球迷留言公开广场与写留言表单，提交进入 pending，经后台审核后在此公开。
 * 作者：Clash727（W08）；星河工坊视觉重构
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;

$this->title = '球迷留言';
$receipt = Yii::$app->session->getFlash('guestbookSubmitted');
?>
<section class="guestbook-page">
    <?= $this->render('../shared/_edition-heading', [
        'eyebrow' => 'SECTION 05 · SUPPORTERS GUESTBOOK',
        'title' => $this->title,
        'description' => '分享你最难忘的 2026 瞬间、支持的国家队或对「非FA 世界杯」的建议。新留言提交后进入待审核状态，审核通过后公开显示。',
        'number' => (int) $pagination->totalCount,
        'label' => '已审核公开留言',
    ]) ?>

    <div class="guestbook-layout">
        <section class="guestbook-compose ed-bracket-hover" aria-label="写留言">
            <span class="cb cb-tl" aria-hidden="true"></span>
            <span class="cb cb-tr" aria-hidden="true"></span>
            <span class="cb cb-bl" aria-hidden="true"></span>
            <span class="cb cb-br" aria-hidden="true"></span>
            <h2>写留言</h2>
            <?php if ($receipt !== null): ?>
                <p class="guestbook-receipt" role="status"><?= Html::encode($receipt) ?></p>
            <?php endif; ?>
            <?php $form = ActiveForm::begin([
                'id' => 'guestbook-form',
                'action' => ['guestbook/create'],
                'enableClientValidation' => false,
            ]); ?>
                <?= $form->field($model, 'nickname')->textInput([
                    'maxlength' => 80,
                    'autocomplete' => 'nickname',
                    'required' => true,
                    'placeholder' => '你的昵称',
                ]) ?>
                <?= $form->field($model, 'body')->textarea([
                    'maxlength' => 2000,
                    'rows' => 5,
                    'required' => true,
                    'placeholder' => '写下你的观赛感言或想对星河工坊说的话……',
                ]) ?>
                <?= Html::submitButton('提交留言', ['class' => 'button']) ?>
            <?php ActiveForm::end(); ?>
        </section>

        <section class="guestbook-messages" aria-label="公开留言">
            <h2>留言墙</h2>
            <?php if ($messages === []): ?><p class="guestbook-empty">暂无留言</p><?php endif; ?>
            <?php foreach ($messages as $message): ?>
                <?= $this->render('../shared/_guest-message', ['message' => $message]) ?>
            <?php endforeach; ?>
            <?= LinkPager::widget([
                'pagination' => $pagination,
                'options' => ['class' => 'guestbook-pager'],
                'prevPageLabel' => '上一页',
                'nextPageLabel' => '下一页',
                'maxButtonCount' => 5,
            ]) ?>
        </section>
    </div>
</section>
