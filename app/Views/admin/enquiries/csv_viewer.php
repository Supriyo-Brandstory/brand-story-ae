<?php
$headers = $headers ?? [];
$contactRows = $contactRows ?? [];
$careerRows = $careerRows ?? [];
$allRows = $allRows ?? [];

$renderLeadTable = function (array $rows, string $emptyText) use ($headers) {
?>
    <div class="table-responsive lead-sheet-scroll">
        <table class="table table-hover table-bordered align-middle mb-0 lead-sheet-table">
            <thead class="table-dark">
                <tr>
                    <th class="text-center" style="width: 44px;">#</th>
                    <?php foreach ($headers as $h): ?>
                        <th><?= htmlspecialchars($h) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rows)): ?>
                    <?php foreach ($rows as $idx => $row): ?>
                        <tr>
                            <td class="text-center text-muted fw-semibold"><?= $idx + 1 ?></td>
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
                                    <?php elseif ($h === 'Page URL' && preg_match('#^https?://#i', $val)): ?>
                                        <a href="<?= htmlspecialchars($val) ?>" target="_blank" rel="noopener noreferrer" class="lead-url-link" title="<?= htmlspecialchars($val) ?>">
                                            <?= htmlspecialchars($val) ?>
                                        </a>
                                    <?php elseif ($h === 'Message / Details'): ?>
                                        <div class="lead-msg-cell"><?= htmlspecialchars($val) ?></div>
                                    <?php elseif (in_array($h, ['Phone', 'Monday CRM Item ID', 'Submitted At'], true)): ?>
                                        <span class="text-nowrap"><?= htmlspecialchars($val) ?></span>
                                    <?php else: ?>
                                        <span><?= htmlspecialchars($val) ?></span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= count($headers) + 1 ?>" class="text-center text-muted py-5">
                            <?= htmlspecialchars($emptyText) ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
};
?>

<style>
    .lead-sheet-wrap {
        min-width: 0;
        width: 100%;
    }

    .lead-sheet-card {
        border-radius: 12px;
        overflow: hidden;
    }

    .lead-sheet-tabs {
        gap: 6px;
        border-bottom: 0;
    }

    .lead-sheet-tabs .nav-link {
        border: 1px solid transparent;
        border-radius: 8px 8px 0 0;
        color: #4b5563;
        padding: 10px 16px;
        font-size: 13.5px;
    }

    .lead-sheet-tabs .nav-link:hover {
        color: #111827;
        background: #f9fafb;
    }

    .lead-sheet-tabs .nav-link.active {
        color: #111827;
        background: #ffffff;
        border-color: #dee2e6 #dee2e6 #ffffff;
    }

    .lead-sheet-scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .lead-sheet-table {
        font-size: 12.5px;
        margin-bottom: 0;
    }

    .lead-sheet-table thead th {
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        padding: 10px 12px;
        vertical-align: middle;
        border-color: #374151;
    }

    .lead-sheet-table tbody td {
        padding: 10px 12px;
        vertical-align: top;
        color: #1f2937;
    }

    .lead-msg-cell {
        min-width: 180px;
        max-width: 260px;
        white-space: pre-wrap;
        word-break: break-word;
        font-size: 12px;
        line-height: 1.45;
    }

    .lead-url-link {
        display: inline-block;
        max-width: 210px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: bottom;
        font-size: 12px;
    }
</style>

<main class="container-fluid py-4 lead-sheet-wrap">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1 fw-bold">
                <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>Leads Sheet (Contact Us &amp; Career Tabs)
            </h1>
            <p class="text-muted small mb-0">Contact Us and Career submissions organized into separate tabs and downloadable as a multi-tab Excel workbook.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= route('admin.enquiries.index') ?>" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center">
                <i class="bi bi-arrow-left me-1"></i> Back to Enquiries
            </a>
            <a href="<?= route('admin.enquiries.export_csv') ?>?download=xlsx" class="btn btn-sm btn-success d-inline-flex align-items-center">
                <i class="bi bi-file-earmark-excel me-1"></i> Download Excel (.xlsx with Tabs)
            </a>
            <a href="<?= route('admin.enquiries.export_csv') ?>?download=csv&amp;type=all" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center">
                <i class="bi bi-download me-1"></i> Download CSV
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 lead-sheet-card">
        <div class="card-header bg-light pt-3 pb-0 px-3 border-bottom">
            <ul class="nav nav-tabs card-header-tabs lead-sheet-tabs" id="leadSheetTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold" id="tab-contact" data-bs-toggle="tab" data-bs-target="#pane-contact" type="button" role="tab">
                        Contact Us <span class="badge bg-primary ms-1"><?= count($contactRows) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="tab-career" data-bs-toggle="tab" data-bs-target="#pane-career" type="button" role="tab">
                        Career <span class="badge bg-warning text-dark ms-1"><?= count($careerRows) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="tab-all" data-bs-toggle="tab" data-bs-target="#pane-all" type="button" role="tab">
                        All Leads <span class="badge bg-secondary ms-1"><?= count($allRows) ?></span>
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content" id="leadSheetTabsContent">
                <div class="tab-pane fade show active" id="pane-contact" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-white border-bottom">
                        <span class="small text-muted">Showing <strong><?= count($contactRows) ?></strong> Contact Us lead(s)</span>
                        <a href="<?= route('admin.enquiries.export_csv') ?>?download=csv&amp;type=contact" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download me-1"></i> Download Contact Us CSV
                        </a>
                    </div>
                    <?php $renderLeadTable($contactRows, 'No Contact Us leads recorded yet.'); ?>
                </div>

                <div class="tab-pane fade" id="pane-career" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-white border-bottom">
                        <span class="small text-muted">Showing <strong><?= count($careerRows) ?></strong> Career lead(s)</span>
                        <a href="<?= route('admin.enquiries.export_csv') ?>?download=csv&amp;type=career" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download me-1"></i> Download Career CSV
                        </a>
                    </div>
                    <?php $renderLeadTable($careerRows, 'No Career leads recorded yet.'); ?>
                </div>

                <div class="tab-pane fade" id="pane-all" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-white border-bottom">
                        <span class="small text-muted">Showing <strong><?= count($allRows) ?></strong> total lead(s)</span>
                        <a href="<?= route('admin.enquiries.export_csv') ?>?download=csv&amp;type=all" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download me-1"></i> Download All CSV
                        </a>
                    </div>
                    <?php $renderLeadTable($allRows, 'No leads recorded yet.'); ?>
                </div>
            </div>
        </div>
    </div>
</main>
