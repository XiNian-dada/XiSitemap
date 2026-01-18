<?php
/**
 * Sitemap (XiSitemap)
 * @package XiSitemap
 * @author XiNian-dada
 * @version 1.0.2
 * @link https://leeinx.com
 */

if (!defined('__TYPECHO_ROOT_DIR__')) exit;

class XiSitemap_Plugin implements Typecho_Plugin_Interface
{
    public static function activate()
    {
        // 注册路由：告诉 Typecho，访问 /sitemap.xml 时，去找 XiSitemap_Action 类
        Helper::addRoute('sitemap', '/sitemap.xml', 'XiSitemap_Action', 'render');
        return _t('Sitemap 已激活');
    }

    public static function deactivate()
    {
        Helper::removeRoute('sitemap');
    }

    public static function config(Typecho_Widget_Helper_Form $form) {}
    public static function personalConfig(Typecho_Widget_Helper_Form $form) {}
}