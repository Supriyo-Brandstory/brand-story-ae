<?php

namespace App\Controllers\Admin;

use App\Models\RelatedService;

class AdminRelatedServiceController extends AdminBaseController
{
    private RelatedService $relatedServiceModel;

    public function __construct()
    {
        parent::__construct();
        $this->relatedServiceModel = new RelatedService();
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

    private function extractServicesFromPost(): array
    {
        $titles = $_POST['service_title'] ?? [];
        $urls = $_POST['service_url'] ?? [];
        $services = [];

        foreach ($titles as $idx => $title) {
            $t = trim((string)$title);
            $u = trim((string)($urls[$idx] ?? ''));
            if ($t !== '' && $u !== '') {
                $services[] = ['title' => $t, 'url' => $u];
            }
        }
        return $services;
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
            $whereSql = "WHERE page_url LIKE ? OR section_title LIKE ?";
            $params = ["%{$search}%", "%{$search}%"];
        }

        $totalResult = $this->relatedServiceModel->query("SELECT COUNT(*) as total FROM related_services {$whereSql}", $params);
        $totalItems = (int)($totalResult[0]['total'] ?? 0);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));

        $db = \App\Core\Database::connect();
        $stmt = $db->prepare("SELECT * FROM related_services {$whereSql} ORDER BY id DESC LIMIT ? OFFSET ?");
        $i = 1;
        foreach ($params as $p) {
            $stmt->bindValue($i++, $p);
        }
        $stmt->bindValue($i++, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue($i++, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $this->adminView('related_services/index', [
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
        return $this->adminView('related_services/create');
    }

    public function store()
    {
        $this->requireAdminAuth();
        csrf_verify();

        $pageUrl = $this->normalizePageUrl($_POST['page_url'] ?? '');
        $sectionTitle = trim($_POST['section_title'] ?? 'Explore Related Services');
        if ($sectionTitle === '') {
            $sectionTitle = 'Explore Related Services';
        }
        $services = $this->extractServicesFromPost();
        $isActive = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 1 : 0;

        if ($pageUrl === '' || empty($services)) {
            $_SESSION['error'] = 'Page URL and at least one related service are required.';
            header('Location: ' . route('admin.related_services.create'));
            exit;
        }

        $existing = $this->relatedServiceModel->query("SELECT id FROM related_services WHERE page_url = ? LIMIT 1", [$pageUrl]);
        if (!empty($existing)) {
            $_SESSION['error'] = 'A Related Services section for this Page URL already exists.';
            header('Location: ' . route('admin.related_services.create'));
            exit;
        }

        $this->relatedServiceModel->save([
            'page_url' => $pageUrl,
            'section_title' => $sectionTitle,
            'services_json' => json_encode($services, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'is_active' => $isActive,
        ]);

        $_SESSION['success'] = 'Related services saved successfully.';
        header('Location: ' . route('admin.related_services.index'));
        exit;
    }

    public function edit($id)
    {
        $this->requireAdminAuth();
        $item = $this->relatedServiceModel->find($id);
        if (!$item) {
            $_SESSION['error'] = 'Record not found.';
            header('Location: ' . route('admin.related_services.index'));
            exit;
        }

        return $this->adminView('related_services/edit', ['item' => $item]);
    }

    public function update($id)
    {
        $this->requireAdminAuth();
        csrf_verify();

        $item = $this->relatedServiceModel->find($id);
        if (!$item) {
            $_SESSION['error'] = 'Record not found.';
            header('Location: ' . route('admin.related_services.index'));
            exit;
        }

        $pageUrl = $this->normalizePageUrl($_POST['page_url'] ?? '');
        $sectionTitle = trim($_POST['section_title'] ?? 'Explore Related Services');
        if ($sectionTitle === '') {
            $sectionTitle = 'Explore Related Services';
        }
        $services = $this->extractServicesFromPost();
        $isActive = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 1 : 0;

        if ($pageUrl === '' || empty($services)) {
            $_SESSION['error'] = 'Page URL and at least one related service are required.';
            header('Location: ' . route('admin.related_services.edit', ['id' => $id]));
            exit;
        }

        $existing = $this->relatedServiceModel->query("SELECT id FROM related_services WHERE page_url = ? AND id != ? LIMIT 1", [$pageUrl, $id]);
        if (!empty($existing)) {
            $_SESSION['error'] = 'Another record already uses this Page URL.';
            header('Location: ' . route('admin.related_services.edit', ['id' => $id]));
            exit;
        }

        $this->relatedServiceModel->save([
            'id' => $id,
            'page_url' => $pageUrl,
            'section_title' => $sectionTitle,
            'services_json' => json_encode($services, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'is_active' => $isActive,
        ]);

        $_SESSION['success'] = 'Related services updated successfully.';
        header('Location: ' . route('admin.related_services.index'));
        exit;
    }

    public function destroy($id)
    {
        $this->requireAdminAuth();
        csrf_verify();

        $this->relatedServiceModel->delete($id);
        $_SESSION['success'] = 'Related services deleted successfully.';
        header('Location: ' . route('admin.related_services.index'));
        exit;
    }
}
