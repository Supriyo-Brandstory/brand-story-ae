<main class="container-fluid py-4">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="bi bi-plus-circle text-primary me-2"></i> Add Manual Breadcrumb</h1>
        <a href="<?= route('admin.breadcrumbs.index') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <form action="<?= route('admin.breadcrumbs.store') ?>" method="POST">
            <?= csrf_token() ?>
            <div class="card-body p-4">
                <div class="mb-4">
                    <label for="page_url" class="form-label fw-semibold">Page URL <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="page_url" name="page_url" placeholder="e.g. /pay-per-click-ppc-services-in-dubai or /ar/about" required>
                    <div class="form-text">The page path where this manual breadcrumb trail will override the automatic breadcrumb.</div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-semibold mb-0">Breadcrumb Steps (Left to Right) <span class="text-danger">*</span></label>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addBcRowBtn">
                        <i class="bi bi-plus-lg me-1"></i> Add Step
                    </button>
                </div>

                <div id="bcRowsContainer" class="d-flex flex-column gap-2 mb-4">
                    <div class="row g-2 align-items-center bc-row">
                        <div class="col-md-5">
                            <input type="text" name="bc_label[]" class="form-control" value="Home" placeholder="Label (e.g. Home)" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="bc_url[]" class="form-control" value="/" placeholder="URL (leave blank for last active item)">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-bc-row" title="Remove">&times;</button>
                        </div>
                    </div>
                    <div class="row g-2 align-items-center bc-row">
                        <div class="col-md-5">
                            <input type="text" name="bc_label[]" class="form-control" value="Services" placeholder="Label (e.g. Services)" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="bc_url[]" class="form-control" value="/services/" placeholder="URL (leave blank for last active item)">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-bc-row" title="Remove">&times;</button>
                        </div>
                    </div>
                    <div class="row g-2 align-items-center bc-row">
                        <div class="col-md-5">
                            <input type="text" name="bc_label[]" class="form-control" placeholder="Current Page Label (e.g. PPC Services)" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="bc_url[]" class="form-control" placeholder="Leave blank for active current page">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-bc-row" title="Remove">&times;</button>
                        </div>
                    </div>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                    <label class="form-check-label fw-semibold" for="is_active">Active (Show on Frontend)</label>
                </div>
            </div>
            <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
                <a href="<?= route('admin.breadcrumbs.index') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Breadcrumb</button>
            </div>
        </form>
    </div>
</main>

<script>
document.getElementById('addBcRowBtn').addEventListener('click', function () {
    const container = document.getElementById('bcRowsContainer');
    const row = document.createElement('div');
    row.className = 'row g-2 align-items-center bc-row';
    row.innerHTML = `
        <div class="col-md-5"><input type="text" name="bc_label[]" class="form-control" placeholder="Label" required></div>
        <div class="col-md-6"><input type="text" name="bc_url[]" class="form-control" placeholder="URL (leave blank for active item)"></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm remove-bc-row" title="Remove">&times;</button></div>
    `;
    container.appendChild(row);
});
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-bc-row')) {
        const rows = document.querySelectorAll('#bcRowsContainer .bc-row');
        if (rows.length > 1) e.target.closest('.bc-row').remove();
    }
});
</script>
