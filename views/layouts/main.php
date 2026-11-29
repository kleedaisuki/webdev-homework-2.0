<?php
/**
 * 用途：全站公共布局、「非FA 世界杯」几何线性标志、七项一级导航与场景化样式隔离加载。
 * 作者：Clash727（身份入口）、zhixiu-feng（公共导航与布局）；星河工坊重构
 */

use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);
$route = Yii::$app->controller->getRoute();
$navigation = [
    ['赛事总览', ['site/index'], $route === 'site/index'],
    ['赛程赛果', ['world-cup/index'], str_starts_with($route, 'world-cup/')],
    ['球队档案', ['edition/teams'], in_array($route, ['edition/teams', 'edition/team'], true)],
    ['球场巡礼', ['edition/venues'], in_array($route, ['edition/venues', 'edition/venue'], true)],
    ['数据看板', ['edition/stats'], $route === 'edition/stats'],
    ['球迷留言', ['guestbook/index'], str_starts_with($route, 'guestbook/')],
    ['团队交付', ['team/index'], str_starts_with($route, 'team/') || $route === 'site/project' || $route === 'download/index'],
];

$isHome = $route === 'site/index';
$editionTheme = match (true) {
    str_starts_with($route, 'world-cup/') => 'results',
    in_array($route, ['edition/teams', 'edition/team'], true) => 'teams',
    in_array($route, ['edition/venues', 'edition/venue'], true) => 'venues',
    $route === 'edition/stats' => 'stats',
    str_starts_with($route, 'guestbook/') => 'fans',
    str_starts_with($route, 'team/'), $route === 'site/project', $route === 'download/index' => 'team',
    default => null,
};
$isInner = !$isHome && $editionTheme !== null;
$isAdmin = !$isHome && !$isInner;

if ($isInner) {
    $this->registerCssFile('@web/css/inner-2026.css', ['depends' => [AppAsset::class]]);
    $this->registerJsFile('@web/js/inner-2026.js', ['depends' => [AppAsset::class]]);
} elseif ($isAdmin) {
    $this->registerCssFile('@web/css/admin-2026.css', ['depends' => [AppAsset::class]]);
}

$bodyClass = $isHome ? 'page-home-2026' : ($isInner ? 'page-inner-2026' : 'page-admin-2026');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>">
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="<?= Html::encode(Url::to('@web/favicon.svg')) ?>">
    <link rel="alternate icon" href="<?= Html::encode(Url::to('@web/favicon.ico')) ?>">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title . ' · ' . Yii::$app->name) ?></title>
    <?php $this->head() ?>
</head>
<body class="<?= $bodyClass ?>"<?= $isHome ? ' data-scroll-theme="hero" data-hero-palette="cobalt"' : '' ?><?= $isInner ? ' data-edition="' . Html::encode($editionTheme) . '"' : '' ?>>
<?php $this->beginBody() ?>
<a class="skip-link" href="#main-content">跳到正文</a>
<header class="site-header<?= $isHome ? ' site-header-2026' : '' ?>">
    <div class="site-header-inner">
        <a class="brand brand-config" href="<?= Html::encode(Url::to(['site/index'])) ?>" aria-label="非FA 世界杯 2026 赛事总览">
            <span class="brand-angled" aria-hidden="true">
                <i class="ba-tl"></i><i class="ba-bl"></i>
                <span class="brand-word">非FA 世界杯</span>
                <i class="ba-tr"></i><i class="ba-br"></i>
            </span>
            <span class="brand-bracket" aria-hidden="true">
                <i class="bb-tl"></i><i class="bb-tr"></i>
                <span class="brand-year-num">2026</span>
                <i class="bb-bl"></i><i class="bb-br"></i>
            </span>
        </a>
        <nav class="site-nav" aria-label="主导航">
            <?php foreach ($navigation as [$label, $url, $active]): ?>
                <?= Html::a($label, $url, ['class' => $active ? 'is-active' : null, 'aria-current' => $active ? 'page' : null]) ?>
            <?php endforeach; ?>
        </nav>
        <div class="account-nav">
            <?php if (Yii::$app->user->isGuest): ?>
                <?= Html::a('管理员登录', ['auth/login']) ?>
            <?php else: ?>
                <?= Html::a('管理工作台', ['admin/index']) ?>
                <?= Html::beginForm(['auth/logout'], 'post', ['class' => 'logout-form']) ?>
                    <?= Html::submitButton('退出登录', ['class' => 'button-link']) ?>
                <?= Html::endForm() ?>
            <?php endif; ?>
        </div>
    </div>
</header>
<main id="main-content" class="container<?= $isHome ? ' container-home-2026' : '' ?>">
    <?= $content ?>
</main>
<footer class="site-footer<?= $isHome ? ' site-footer-2026' : '' ?>">
    <div class="site-footer-inner">
        <span>非FA 世界杯 · 2026 美加墨专题 · 星河工坊</span>
        <span>南开大学《互联网数据库开发》课程项目 · 非 FIFA 官方网站</span>
        <?= Html::a('项目仓库 ↗', 'https://github.com/kleedaisuki/webdev-homework-2.0', ['target' => '_blank', 'rel' => 'noopener noreferrer']) ?>
    </div>
</footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
