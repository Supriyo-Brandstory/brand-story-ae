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
                <i class="bi bi-signpost-split text-primary me-2"></i> Manual Breadcrumbs
            </h1>
            <small class="text-muted">Override automatic breadcrumbs for any specific Page URL</small>
        </div>
        <a href="<?= route('admin.breadcrumbs.create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Manual Breadcrumb
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="<?= route('admin.breadcrumbs.index') ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0"
                               placeholder="Search by Page URL or breadcrumb label..."
                               value="<?= htmlspecialchars($search ?? '') ?>">
                        <?php if (!empty($search)): ?>
                            <a href="<?= route('admin.breadcrumbs.index') ?>" class="btn btn-outline-secondary">Clear</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white">Show</span>
                        <input type="number" name="per_page" class="form-control" min="1" max="500"
                               value="<?= (int)($perPage ?? 20) ?>">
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
                            <th style="width: 60px;">#</th>
                            <th>Page URL</th>
                            <th>Breadcrumb Trail</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items)): ?>
                            <?php
                            $snOffset = (($currentPage ?? 1) - 1) * ($perPage ?? 20);
                            foreach ($items as $idx => $item):
                                $trail = json_decode((string)($item['items_json'] ?? '[]'), true) ?: [];
                                $trailText = implode(' › ', array_map(static fn($t) => (string)($t['label'] ?? ''), $trail));
                            ?>
                                <tr>
                                    <td><?= $snOffset + $idx + 1 ?></td>
                                    <td><code><?= htmlspecialchars($item['page_url']) ?></code></td>
                                    <td><small><?= htmlspecialchars($trailText) ?></small></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <a href="<?= route('admin.breadcrumbs.edit', ['id' => $item['id']]) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= route('admin.breadcrumbs.destroy', ['id' => $item['id']]) ?>" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this manual breadcrumb?');">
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
                                <td colspan="5" class="text-center text-muted py-5">
                                    No manual breadcrumbs configured yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (($totalPages ?? 1) > 1): ?>
                <?php
                $baseQuery = array_filter(['search' => $search ?? '', 'per_page' => $perPage ?? 20], static fn($v) => $v !== '');
                $buildPageUrl = static fn(int $p): string => route('admin.breadcrumbs.index') . '?' . http_build_query(array_merge($baseQuery, ['page' => $p]));
                ?>
                <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light">
                    <small class="text-muted">Page <?= $currentPage ?> of <?= $totalPages ?> (<?= number_format($totalItems) ?> total)</small>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>"><a class="page-link" href="<?= $buildPageUrl(max(1, $currentPage - 1)) ?>">&laquo; Prev</a></li>
                        <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>"><a class="page-link" href="<?= $buildPageUrl(min($totalPages, $currentPage + 1)) ?>">Next &raquo;</a></li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
