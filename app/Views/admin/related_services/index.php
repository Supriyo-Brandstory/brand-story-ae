<main class="container-fluid py-4">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="bi bi-grid-3x3-gap text-primary me-2"></i> Explore Related Services
            </h1>
            <small class="text-muted">Total <?= number_format($totalItems ?? 0) ?> page(s) configured</small>
        </div>
        <a href="<?= route('admin.related_services.create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Related Services
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="<?= route('admin.related_services.index') ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0"
                               placeholder="Search by Page URL or Section Title..."
                               value="<?= htmlspecialchars($search ?? '') ?>">
                        <?php if (!empty($search)): ?>
                            <a href="<?= route('admin.related_services.index') ?>?per_page=<?= (int)($perPage ?? 20) ?>" class="btn btn-outline-secondary">Clear</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white">Show</span>
                        <input type="number" name="per_page" class="form-control" min="1" max="500"
                               value="<?= (int)($perPage ?? 20) ?>" title="Rows per page (max 500)">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Apply</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>Page URL</th>
                            <th>Section Title</th>
                            <th>Links Count</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items)): ?>
                            <?php
                            $snOffset = (($currentPage ?? 1) - 1) * ($perPage ?? 20);
                            foreach ($items as $idx => $item):
                                $links = json_decode((string)($item['services_json'] ?? '[]'), true) ?: [];
                            ?>
                                <tr>
                                    <td><?= $snOffset + $idx + 1 ?></td>
                                    <td><code><?= htmlspecialchars($item['page_url']) ?></code></td>
                                    <td><?= htmlspecialchars($item['section_title']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= count($links) ?> Services</span></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <a href="<?= route('admin.related_services.edit', ['id' => $item['id']]) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= route('admin.related_services.destroy', ['id' => $item['id']]) ?>" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this related services section?');">
                                            <?= csrf_token() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger ms-1" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    No related services configured yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (($totalPages ?? 1) > 1): ?>
                <?php
                $baseQuery = array_filter([
                    'search' => $search ?? '',
                    'per_page' => $perPage ?? 20,
                ], static fn($v) => $v !== '');
                $buildPageUrl = static function (int $p) use ($baseQuery): string {
                    return route('admin.related_services.index') . '?' . http_build_query(array_merge($baseQuery, ['page' => $p]));
                };
                $startPage = max(1, ($currentPage ?? 1) - 3);
                $endPage = min($totalPages, ($currentPage ?? 1) + 3);
                $fromRow = $snOffset + 1;
                $toRow = min($totalItems, $snOffset + count($items));
                ?>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 border-top bg-light">
                    <div class="small text-muted">
                        Showing <strong><?= number_format($fromRow) ?></strong> to <strong><?= number_format($toRow) ?></strong> of <strong><?= number_format($totalItems) ?></strong> entries
                    </div>
                    <nav aria-label="Related services pagination">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= $buildPageUrl(max(1, $currentPage - 1)) ?>">&laquo; Prev</a>
                            </li>
                            <?php if ($startPage > 1): ?>
                                <li class="page-item"><a class="page-link" href="<?= $buildPageUrl(1) ?>">1</a></li>
                                <?php if ($startPage > 2): ?>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                                <li class="page-item <?= ($p === $currentPage) ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= $buildPageUrl($p) ?>"><?= $p ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($endPage < $totalPages): ?>
                                <?php if ($endPage < $totalPages - 1): ?>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                <?php endif; ?>
                                <li class="page-item"><a class="page-link" href="<?= $buildPageUrl($totalPages) ?>"><?= $totalPages ?></a></li>
                            <?php endif; ?>

                            <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= $buildPageUrl(min($totalPages, $currentPage + 1)) ?>">Next &raquo;</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
