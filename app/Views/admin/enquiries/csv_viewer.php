<main class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">
            <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i> Combined Leads CSV
        </h1>
        <div class="d-flex gap-2">
            <a href="<?= route('admin.enquiries.index') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Enquiries
            </a>
            <a href="<?= route('admin.enquiries.export_csv') ?>?download=1" class="btn btn-success">
                <i class="bi bi-download me-1"></i> Download CSV
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Showing <?= count($rows ?? []) ?> recorded lead(s) from <code>storage/leads/all_leads.csv</code></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <?php foreach (($headers ?? []) as $h): ?>
                                <th><?= htmlspecialchars($h) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rows)): ?>
                            <?php foreach ($rows as $idx => $row): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <?php foreach ($headers as $colIdx => $h): ?>
                                        <?php $val = $row[$colIdx] ?? ''; ?>
                                        <td>
                                            <?php if ($h === 'Monday CRM Status'): ?>
                                                <span class="badge <?= $val === 'Synced' ? 'bg-success' : 'bg-secondary' ?>">
                                                    <?= htmlspecialchars($val) ?>
                                                </span>
                                            <?php elseif ($h === 'Lead Type'): ?>
                                                <span class="badge <?= strtolower($val) === 'career' ? 'bg-warning text-dark' : 'bg-primary' ?>">
                                                    <?= htmlspecialchars($val) ?>
                                                </span>
                                            <?php elseif ($h === 'Message / Details'): ?>
                                                <div style="max-width: 280px; white-space: pre-wrap; font-size: 12px;"><?= htmlspecialchars($val) ?></div>
                                            <?php else: ?>
                                                <small><?= htmlspecialchars($val) ?></small>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= count($headers ?? []) + 1 ?>" class="text-center text-muted py-5">
                                    No leads recorded in CSV yet. New Contact and Career submissions will appear here automatically.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
