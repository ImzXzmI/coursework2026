<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/siti.css',
        'css/catalog.css',
'css/cartItem.css',
        'css/lki.css',
        'css/lkview.css',
        'css/main.css',
        'css/carousel.css',
        'css/styleGarand.css',
        'css/Delivery.css',
        'css/worki.css',
        'css/footeri.css',
        'css/registr.css',
         'css/logini.css',
         'css/fonts.css',
                  'css/order.css',

    ];
    public $js = [
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset'
    ];
}
