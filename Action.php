<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

class XiSitemap_Action extends Typecho_Widget
{
    /**
     * 必须存在的 execute 方法，用于满足 Widget 接口
     */
    public function execute()
    {
        // 留空即可
    }

    /**
     * 真正的渲染逻辑
     */
    public function render()
    {
        $db = Typecho_Db::get();
        $options = Typecho_Widget::widget('Widget_Options');

        header("Content-Type: application/xml");
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // --- 1. 首页 ---
        echo "\n\t<url>\n";
        echo "\t\t<loc>" . $options->siteUrl . "</loc>\n";
        echo "\t\t<lastmod>" . date('c', time()) . "</lastmod>\n";
        echo "\t\t<changefreq>daily</changefreq>\n";
        echo "\t\t<priority>1.0</priority>\n";
        echo "\t</url>";

        // --- 2. 文章 (type=post) ---
        $posts = $db->fetchAll($db->select()->from('table.contents')
            ->where('type = ?', 'post')
            ->where('status = ?', 'publish')
            ->order('modified', Typecho_Db::SORT_DESC)
            ->limit(500));

        foreach ($posts as $post) {
            // 使用 Typecho 原生组件生成伪静态链接
            $val = Typecho_Widget::widget('Widget_Abstract_Contents')->push($post);
            
            echo "\n\t<url>\n";
            echo "\t\t<loc>" . $val['permalink'] . "</loc>\n";
            echo "\t\t<lastmod>" . date('c', $val['modified']) . "</lastmod>\n";
            echo "\t\t<changefreq>weekly</changefreq>\n";
            echo "\t\t<priority>0.8</priority>\n";
            echo "\t</url>";
        }

        // --- 3. 页面 (type=page) ---
        $pages = $db->fetchAll($db->select()->from('table.contents')
            ->where('type = ?', 'page')
            ->where('status = ?', 'publish')
            ->order('modified', Typecho_Db::SORT_DESC));

        foreach ($pages as $page) {
            $val = Typecho_Widget::widget('Widget_Abstract_Contents')->push($page);

            echo "\n\t<url>\n";
            echo "\t\t<loc>" . $val['permalink'] . "</loc>\n";
            echo "\t\t<lastmod>" . date('c', $val['modified']) . "</lastmod>\n";
            echo "\t\t<changefreq>monthly</changefreq>\n";
            echo "\t\t<priority>0.8</priority>\n";
            echo "\t</url>";
        }

        echo "\n</urlset>";
    }
}