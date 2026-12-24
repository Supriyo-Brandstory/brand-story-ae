<main class="container-fluid py-4">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="bi bi-pencil-square text-warning me-2"></i> Edit Footer HTML &amp; CSS</h1>
        <a href="<?= route('admin.footer_contents.index') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <form action="<?= route('admin.footer_contents.update', ['id' => $item['id']]) ?>" method="POST">
            <?= csrf_token() ?>
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="page_url" class="form-label fw-semibold">Page URL <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="page_url" name="page_url" value="<?= htmlspecialchars($item['page_url'] ?? '') ?>" required>
                        <div class="form-text">Use <code>/</code> for Homepage, or the path like <code>/seo-services-company-in-dubai</code>.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-semibold">Admin Label / Title (Optional)</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($item['title'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="html_content" class="form-label fw-semibold">Footer HTML Content</label>
                    <textarea class="form-control font-monospace" id="html_content" name="html_content" rows="10"><?= htmlspecialchars($item['html_content'] ?? '') ?></textarea>
                    <div class="form-text">Rendered inside <code>&lt;footer&gt;</code> below the copyright bar.</div>
                </div>

                <div class="mb-3">
                    <label for="css_content" class="form-label fw-semibold">Custom CSS (Optional)</label>
                    <textarea class="form-control font-monospace" id="css_content" name="css_content" rows="6"><?= htmlspecialchars($item['css_content'] ?? '') ?></textarea>
                    <div class="form-text">Do not include <code>&lt;style&gt;</code> tags; they are added automatically.</div>
                </div>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= !empty($item['is_active']) ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold" for="is_active">Active (Show on Frontend)</label>
                </div>
            </div>
            <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
                <a href="<?= route('admin.footer_contents.index') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Footer Content</button>
            </div>
        </form>
    </div>
</main>
