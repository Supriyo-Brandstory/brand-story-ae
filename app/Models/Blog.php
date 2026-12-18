<?php
namespace App\Models;

use App\Core\BaseModel;
use PDO;

class Blog extends BaseModel
{
    protected string $table = 'blogs';
    protected $fillable = ['blog_category_id', 'blog_sub_category_id', 'title', 'slug', 'description', 'image', 'is_arabic', 'created_at'];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_sub_category_id');
    }

    public function searchBlogs(string $search = '', int $perPage = 10, int $page = 1, string $lang = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $conditions = [];

        $search = trim($search);
        if ($search !== '') {
            $searchTerm = "%{$search}%";

            // Extract slug if user pastes a full URL or /blogs/slug/ or /ar/blogs/slug/ path
            $slugCandidate = $search;
            if (preg_match('#^https?://#i', $slugCandidate)) {
                $parsedPath = parse_url($slugCandidate, PHP_URL_PATH) ?: '';
                $slugCandidate = $parsedPath;
            }
            $slugCandidate = trim($slugCandidate, '/');
            if (str_starts_with($slugCandidate, 'ar/blogs/')) {
                $slugCandidate = substr($slugCandidate, 9);
            } elseif (str_starts_with($slugCandidate, 'blogs/')) {
                $slugCandidate = substr($slugCandidate, 6);
            }
            $slugCandidate = trim($slugCandidate, '/');

            if ($slugCandidate !== '' && $slugCandidate !== $search) {
                $conditions[] = "(title LIKE ? OR slug LIKE ? OR slug LIKE ?)";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = "%{$slugCandidate}%";
            } else {
                $conditions[] = "(title LIKE ? OR slug LIKE ?)";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
        }

        if ($lang === 'ar') {
            $conditions[] = "is_arabic = 1";
        } elseif ($lang === 'en') {
            $conditions[] = "(is_arabic = 0 OR is_arabic IS NULL)";
        }

        $whereSql = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} {$whereSql}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $sql = "SELECT * FROM {$this->table} {$whereSql} ORDER BY created_at DESC, id DESC LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);

        $i = 1;
        foreach ($params as $param) {
            $stmt->bindValue($i++, $param);
        }
        $stmt->bindValue($i++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($i++, $offset, PDO::PARAM_INT);

        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int)max(1, ceil($total / $perPage))
        ];
    }
}
