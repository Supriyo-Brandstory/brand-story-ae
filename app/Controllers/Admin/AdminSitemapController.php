<?php

namespace App\Controllers\Admin;

use App\Models\Sitemap;
use App\Services\SitemapService;

class AdminSitemapController extends AdminBaseController
{
    private Sitemap $sitemapModel;

    public function __construct()
    {
        parent::__construct();
        $this->sitemapModel = new Sitemap();
    }

    public function index()
    {
        $this->requireAdminAuth();

        $activeTab = $_GET['tab'] ?? 'pages';
        if (!in_array($activeTab, ['pages', 'blogs', 'ar_pages', 'ar_blogs', 'index'])) {
            $activeTab = 'pages';
        }

        $pagesContent = SitemapService::getSitemapContent('pages');
        $blogsContent = SitemapService::getSitemapContent('blogs');
        $arPagesContent = SitemapService::getSitemapContent('ar_pages');
        $arBlogsContent = SitemapService::getSitemapContent('ar_blogs');
        $indexContent = SitemapService::generateIndexXml();

        // Get count of URLs
        preg_match_all('/<loc>(.*?)<\/loc>/i', $pagesContent, $pagesMatches);
        $pagesCount = count($pagesMatches[1] ?? []);

        preg_match_all('/<loc>(.*?)<\/loc>/i', $blogsContent, $blogsMatches);
        $blogsCount = count($blogsMatches[1] ?? []);

        preg_match_all('/<loc>(.*?)<\/loc>/i', $arPagesContent, $arPagesMatches);
        $arPagesCount = count($arPagesMatches[1] ?? []);

        preg_match_all('/<loc>(.*?)<\/loc>/i', $arBlogsContent, $arBlogsMatches);
        $arBlogsCount = count($arBlogsMatches[1] ?? []);

        return $this->adminView('sitemap/index', [
            'activeTab' => $activeTab,
            'pagesContent' => $pagesContent,
            'blogsContent' => $blogsContent,
            'arPagesContent' => $arPagesContent,
            'arBlogsContent' => $arBlogsContent,
            'indexContent' => $indexContent,
            'pagesCount' => $pagesCount,
            'blogsCount' => $blogsCount,
            'arPagesCount' => $arPagesCount,
            'arBlogsCount' => $arBlogsCount
        ]);
    }

    public function update()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $type = $_POST['type'] ?? 'pages';
        if (!in_array($type, ['pages', 'blogs', 'ar_pages', 'ar_blogs'])) {
            $type = 'pages';
        }

        $content = $_POST['content'] ?? '';
        SitemapService::saveSitemapContent($type, $content);

        $labels = [
            'pages' => 'Pages Sitemap',
            'blogs' => 'Post Sitemap',
            'ar_pages' => 'Arabic Pages Sitemap',
            'ar_blogs' => 'Arabic Post Sitemap',
        ];
        $label = $labels[$type] ?? 'Pages Sitemap';
        $_SESSION['success'] = "{$label} updated successfully.";
        header('Location: ' . route('admin.sitemap.index') . '?tab=' . $type);
        exit;
    }

    public function sync()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $count = SitemapService::syncAllPages();

        $_SESSION['success'] = "Successfully synced {$count} URLs across English & Arabic Pages and Post Sitemaps.";
        header('Location: ' . route('admin.sitemap.index'));
        exit;
    }

    public function syncPages()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $count = SitemapService::syncPagesSitemap();

        $_SESSION['success'] = "Successfully synced {$count} English Page URLs to the Pages Sitemap.";
        header('Location: ' . route('admin.sitemap.index') . '?tab=pages');
        exit;
    }

    public function syncBlogs()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $count = SitemapService::syncBlogsSitemap();

        $_SESSION['success'] = "Successfully synced {$count} English Post URLs to the Post Sitemap.";
        header('Location: ' . route('admin.sitemap.index') . '?tab=blogs');
        exit;
    }

    public function syncArPages()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $count = SitemapService::syncArPagesSitemap();

        $_SESSION['success'] = "Successfully synced {$count} Arabic Page URLs to the Arabic Pages Sitemap.";
        header('Location: ' . route('admin.sitemap.index') . '?tab=ar_pages');
        exit;
    }

    public function syncArBlogs()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $count = SitemapService::syncArBlogsSitemap();

        $_SESSION['success'] = "Successfully synced {$count} Arabic Post URLs to the Arabic Post Sitemap.";
        header('Location: ' . route('admin.sitemap.index') . '?tab=ar_blogs');
        exit;
    }
}

