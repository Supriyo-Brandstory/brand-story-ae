<?php

namespace App\Controllers\Admin;

use App\Models\FooterContent;

class AdminFooterContentController extends AdminBaseController
{
    private FooterContent $footerContentModel;

    public function __construct()
    {
        parent::__construct();
        $this->footerContentModel = new FooterContent();
    }

    private function normalizePageUrl(string $url): string
    {
        $url = trim($url);
        if (preg_match('#^https?://#i', $url)) {
            $url = parse_url($url, PHP_URL_PATH) ?: '/';
        }
        $url = '/' . ltrim($url, '/');
        if ($url !== '/') {
            $url = rtrim($url, '/');
        }
        return $url;
    }

    public function index()
    {
        $this->requireAdminAuth();

        $search = trim($_GET['search'] ?? '');
        $perPage = 20;
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($currentPage - 1) * $perPage;

        $whereSql = '';
        $params = [];
        if ($search !== '') {
            $whereSql = "WHERE page_url LIKE ? OR title LIKE ?";
            $params = ["%{$search}%", "%{$search}%"];
        }

        $totalResult = $this->footerContentModel->query("SELECT COUNT(*) as total FROM footer_contents {$whereSql}", $params);
        $totalItems = (int)($totalResult[0]['total'] ?? 0);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));

        $db = \App\Core\Database::connect();
        $stmt = $db->prepare("SELECT * FROM footer_contents {$whereSql} ORDER BY id DESC LIMIT ? OFFSET ?");
        $i = 1;
        foreach ($params as $p) {
            $stmt->bindValue($i++, $p);
        }
        $stmt->bindValue($i++, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue($i++, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $this->adminView('footer_contents/index', [
            'items' => $items,
            'totalItems' => $totalItems,
            'totalPages' => $totalPages,
            'currentPage' => $currentPage,
            'perPage' => $perPage,
            'search' => $search,
        ]);
    }

    public function create()
    {
        $this->requireAdminAuth();
        return $this->adminView('footer_contents/create');
    }

    public function store()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $pageUrl = $this->normalizePageUrl($_POST['page_url'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $htmlContent = $_POST['html_content'] ?? '';
        $cssContent = $_POST['css_content'] ?? '';
        $isActive = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 1 : 0;

        if ($pageUrl === '') {
            $_SESSION['error'] = 'Page URL is required.';
            header('Location: ' . route('admin.footer_contents.create'));
            exit;
        }

        $existing = $this->footerContentModel->query("SELECT id FROM footer_contents WHERE page_url = ? LIMIT 1", [$pageUrl]);
        if (!empty($existing)) {
            $_SESSION['error'] = 'A footer content section for this Page URL already exists.';
            header('Location: ' . route('admin.footer_contents.create'));
            exit;
        }

        $this->footerContentModel->save([
            'page_url' => $pageUrl,
            'title' => $title,
            'html_content' => $htmlContent,
            'css_content' => $cssContent,
            'is_active' => $isActive,
        ]);

        $_SESSION['success'] = 'Footer content created successfully.';
        header('Location: ' . route('admin.footer_contents.index'));
        exit;
    }

    public function edit($id)
    {
        $this->requireAdminAuth();
        $item = $this->footerContentModel->find($id);
        if (!$item) {
            $_SESSION['error'] = 'Footer content record not found.';
            header('Location: ' . route('admin.footer_contents.index'));
            exit;
        }

        return $this->adminView('footer_contents/edit', ['item' => $item]);
    }

    public function update($id)
    {
        $this->requireAdminAuth();
        csrf_verify();

        $item = $this->footerContentModel->find($id);
        if (!$item) {
            $_SESSION['error'] = 'Footer content record not found.';
            header('Location: ' . route('admin.footer_contents.index'));
            exit;
        }

        $pageUrl = $this->normalizePageUrl($_POST['page_url'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $htmlContent = $_POST['html_content'] ?? '';
        $cssContent = $_POST['css_content'] ?? '';
        $isActive = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 1 : 0;

        if ($pageUrl === '') {
            $_SESSION['error'] = 'Page URL is required.';
            header('Location: ' . route('admin.footer_contents.edit', ['id' => $id]));
            exit;
        }

        $existing = $this->footerContentModel->query("SELECT id FROM footer_contents WHERE page_url = ? AND id != ? LIMIT 1", [$pageUrl, $id]);
        if (!empty($existing)) {
            $_SESSION['error'] = 'Another footer content record already uses this Page URL.';
            header('Location: ' . route('admin.footer_contents.edit', ['id' => $id]));
            exit;
        }

        $this->footerContentModel->save([
            'id' => $id,
            'page_url' => $pageUrl,
            'title' => $title,
            'html_content' => $htmlContent,
            'css_content' => $cssContent,
            'is_active' => $isActive,
        ]);

        $_SESSION['success'] = 'Footer content updated successfully.';
        header('Location: ' . route('admin.footer_contents.index'));
        exit;
    }

    public function destroy($id)
    {
        $this->requireAdminAuth();
        csrf_verify();

        $this->footerContentModel->delete($id);
        $_SESSION['success'] = 'Footer content deleted successfully.';
        header('Location: ' . route('admin.footer_contents.index'));
        exit;
    }
}
