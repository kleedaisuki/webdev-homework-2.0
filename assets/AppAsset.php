<?php
/**
 * 用途：全站统一公共基础样式资源包（字体集与基座布局样式）。
 * 作者：Clash727（W01）；星河工坊重构清零
 */

namespace app\assets;

use yii\web\AssetBundle;
use yii\web\YiiAsset;

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = ['css/fonts.css', 'css/base-2026.css'];
    public $js = [];
    public $depends = [YiiAsset::class];
}
