<?php

namespace App\Controllers\Admin;

use App\Models\Breadcrumb;

class AdminBreadcrumbController extends AdminBaseController
{
    private Breadcrumb $breadcrumbModel;

    public function __construct()
    {
        parent::__construct();
        $this->breadcrumbModel = new Breadcrumb();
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

    private function extractItemsFromPost(): array
    {
        $labels = $_POST['bc_label'] ?? [];
        $urls = $_POST['bc_url'] ?? [];
        $items = [];

        foreach ($labels as $idx => $label) {
            $l = trim((string)$label);
            $u = trim((string)($urls[$idx] ?? ''));
            if ($l !== '') {
                $items[] = [
                    'label' => $l,
                    'url' => $u !== '' ? $u : null,
                ];
            }
        }
        return $items;
    }

    public function index()
    {
        $this->requireAdminAuth();

        $search = trim($_GET['search'] ?? '');
        $perPage = (int)($_GET['per_page'] ?? 20);
        if ($perPage < 1) {
            $perPage = 20;
        } elseif ($perPage > 500) {
            $perPage = 500;
        }
        $currentPage = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($currentPage - 1) * $perPage;

        $whereSql = '';
        $params = [];
        if ($search !== '') {
            $whereSql = "WHERE page_url LIKE ? OR items_json LIKE ?";
            $params = ["%{$search}%", "%{$search}%"];
        }

        $totalResult = $this->breadcrumbModel->query("SELECT COUNT(*) as total FROM breadcrumbs {$whereSql}", $params);
        $totalItems = (int)($totalResult[0]['total'] ?? 0);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));

        $db = \App\Core\Database::connect();
        $stmt = $db->prepare("SELECT * FROM breadcrumbs {$whereSql} ORDER BY id DESC LIMIT ? OFFSET ?");
        $i = 1;
        foreach ($params as $p) {
            $stmt->bindValue($i++, $p);
        }
        $stmt->bindValue($i++, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue($i++, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $this->adminView('breadcrumbs/index', [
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
        return $this->adminView('breadcrumbs/create');
    }

    public function store()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $pageUrl = $this->normalizePageUrl($_POST['page_url'] ?? '');
        $items = $this->extractItemsFromPost();
        $isActive = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 1 : 0;

        if ($pageUrl === '' || empty($items)) {
            $_SESSION['error'] = 'Page URL and at least one breadcrumb item are required.';
            header('Location: ' . route('admin.breadcrumbs.create'));
            exit;
        }

        $existing = $this->breadcrumbModel->query("SELECT id FROM breadcrumbs WHERE page_url = ? LIMIT 1", [$pageUrl]);
        if (!empty($existing)) {
            $_SESSION['error'] = 'A manual breadcrumb for this Page URL already exists.';
            header('Location: ' . route('admin.breadcrumbs.create'));
            exit;
        }

        $this->breadcrumbModel->save([
            'page_url' => $pageUrl,
            'items_json' => json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'is_active' => $isActive,
        ]);

        $_SESSION['success'] = 'Manual breadcrumb saved successfully.';
        header('Location: ' . route('admin.breadcrumbs.index'));
        exit;
    }

    public function edit($id)
    {
        $this->requireAdminAuth();
        $item = $this->breadcrumbModel->find($id);
        if (!$item) {
            $_SESSION['error'] = 'Breadcrumb record not found.';
            header('Location: ' . route('admin.breadcrumbs.index'));
            exit;
        }

        return $this->adminView('breadcrumbs/edit', ['item' => $item]);
    }

    public function update($id)
    {
        $this->requireAdminAuth();
        csrf_verify();

        $item = $this->breadcrumbModel->find($id);
        if (!$item) {
            $_SESSION['error'] = 'Breadcrumb record not found.';
            header('Location: ' . route('admin.breadcrumbs.index'));
            exit;
        }

        $pageUrl = $this->normalizePageUrl($_POST['page_url'] ?? '');
        $items = $this->extractItemsFromPost();
        $isActive = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 1 : 0;

        if ($pageUrl === '' || empty($items)) {
            $_SESSION['error'] = 'Page URL and at least one breadcrumb item are required.';
            header('Location: ' . route('admin.breadcrumbs.edit', ['id' => $id]));
            exit;
        }

        $existing = $this->breadcrumbModel->query("SELECT id FROM breadcrumbs WHERE page_url = ? AND id != ? LIMIT 1", [$pageUrl, $id]);
        if (!empty($existing)) {
            $_SESSION['error'] = 'Another record already uses this Page URL.';
            header('Location: ' . route('admin.breadcrumbs.edit', ['id' => $id]));
            exit;
        }

        $this->breadcrumbModel->save([
            'id' => $id,
            'page_url' => $pageUrl,
            'items_json' => json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'is_active' => $isActive,
        ]);

        $_SESSION['success'] = 'Manual breadcrumb updated successfully.';
        header('Location: ' . route('admin.breadcrumbs.index'));
        exit;
    }

    public function destroy($id)
    {
        $this->requireAdminAuth();
        csrf_verify();

        $this->breadcrumbModel->delete($id);
        $_SESSION['success'] = 'Manual breadcrumb deleted successfully.';
        header('Location: ' . route('admin.breadcrumbs.index'));
        exit;
    }
}
