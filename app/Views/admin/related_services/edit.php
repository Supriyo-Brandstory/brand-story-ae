<?php
$servicesList = json_decode((string)($item['services_json'] ?? '[]'), true);
if (!is_array($servicesList) || empty($servicesList)) {
    $servicesList = [['title' => '', 'url' => '']];
}
?>
<main class="container-fluid py-4">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="bi bi-pencil-square text-warning me-2"></i> Edit Explore Related Services</h1>
        <a href="<?= route('admin.related_services.index') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <form action="<?= route('admin.related_services.update', ['id' => $item['id']]) ?>" method="POST">
            <?= csrf_token() ?>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="page_url" class="form-label fw-semibold">Page URL <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="page_url" name="page_url" value="<?= htmlspecialchars($item['page_url'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="section_title" class="form-label fw-semibold">Section Heading</label>
                        <input type="text" class="form-control" id="section_title" name="section_title" value="<?= htmlspecialchars($item['section_title'] ?? 'Explore Related Services') ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-semibold mb-0">Related Service Links <span class="text-danger">*</span></label>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addRsRowBtn">
                        <i class="bi bi-plus-lg me-1"></i> Add Service Link
                    </button>
                </div>

                <div id="rsRowsContainer" class="d-flex flex-column gap-2 mb-4">
                    <?php foreach ($servicesList as $srv): ?>
                        <div class="row g-2 align-items-center rs-row">
                            <div class="col-md-5">
                                <input type="text" name="service_title[]" class="form-control" value="<?= htmlspecialchars($srv['title'] ?? '') ?>" placeholder="Service Title" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="service_url[]" class="form-control" value="<?= htmlspecialchars($srv['url'] ?? '') ?>" placeholder="Service URL" required>
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-rs-row" title="Remove">&times;</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= !empty($item['is_active']) ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold" for="is_active">Active (Show on Frontend)</label>
                </div>
            </div>
            <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
                <a href="<?= route('admin.related_services.index') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Related Services</button>
            </div>
        </form>
    </div>
</main>

<script>
document.getElementById('addRsRowBtn').addEventListener('click', function () {
    const container = document.getElementById('rsRowsContainer');
    const row = document.createElement('div');
    row.className = 'row g-2 align-items-center rs-row';
    row.innerHTML = `
        <div class="col-md-5"><input type="text" name="service_title[]" class="form-control" placeholder="Service Title" required></div>
        <div class="col-md-6"><input type="text" name="service_url[]" class="form-control" placeholder="Service URL" required></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm remove-rs-row" title="Remove">&times;</button></div>
    `;
    container.appendChild(row);
});
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-rs-row')) {
        const rows = document.querySelectorAll('#rsRowsContainer .rs-row');
        if (rows.length > 1) e.target.closest('.rs-row').remove();
    }
});
</script>
