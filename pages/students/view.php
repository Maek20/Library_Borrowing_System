<?php
require_once '../../init/init.php';
requireAdmin();

$id      = (int)($_GET['id'] ?? 0);
$student = getStudentById($db, $id);
if (!$student) redirect('pages/students/list.php');

$history   = getBorrowByStudentId($db, $id);
$stats     = studentIssueStats($db, $id);
$today     = date('Y-m-d');
$pageTitle = 'Student History — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Student History</h5>
    <a href="list.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-start gap-3">
            <div class="flex-shrink-0" style="width:56px;height:56px;border-radius:50%;
                 display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-person-bounding-box fs-1"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="fw-bold mb-1"><?php echo e($student->full_name); ?></h6>
                <p class="text-muted small mb-0">
                    <i class="bi bi-card-text me-1"></i><?php echo e($student->student_id); ?> &nbsp;|&nbsp;
                    <i class="bi bi-envelope me-1"></i><?php echo e($student->email); ?> &nbsp;|&nbsp;
                    <i class="bi bi-phone me-1"></i><?php echo e($student->mobile ?: 'N/A'); ?>
                </p>
            </div>
            <div><?php echo $student->status ? '<span class="badge-active">Active</span>' : '<span class="badge-blocked">Blocked</span>'; ?></div>
        </div>
        <div class="row g-2 mt-3 pt-3 border-top text-center">
            <?php foreach (
                [
                    ['Total',    $stats->total    ?? 0, '#1a237e'],
                    ['Issued',   $stats->issued   ?? 0, '#1565c0'],
                    ['Returned', $stats->returned ?? 0, '#00695c'],
                    ['Overdue',  $stats->overdue  ?? 0, '#b71c1c'],
                ] as [$l, $v, $c]
            ): ?>
                <div class="col-3">
                    <div class="fw-bold" style="font-size:1.5rem;color:<?php echo $c; ?>;"><?php echo $v; ?></div>
                    <div class="text-muted" style="font-size:.75rem;"><?php echo $l; ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-table me-2"></i>Borrowing History</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="text-center">
                    <tr>
                        <th>#</th>
                        <th>Book</th>
                        <th>Category</th>
                        <th>From Date</th>
                        <th>End Date</th>
                        <th>Return Date</th>
                        <th>Fine</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php if ($history): $i = 1;
                        foreach ($history as $h):
                            $ov = ($h['status'] === 'issued' && $h['due_date'] < $today); ?>
                            <tr class="<?php echo $ov ? 'table-danger' : ''; ?>">
                                <td><?php echo $i++; ?></td>
                                <td><span class="fw-semibold"><?php echo e($h['book_title']); ?></span><br>
                                <td><span class="badge bg-info text-dark"><?php echo e($h['category_name']); ?></span></td>
                                <td><?php echo $h['issue_date']; ?></td>
                                <td><?php echo $h['due_date']; ?></td>
                                <td><?php echo $h['return_date'] ?: '---'; ?></td>
                                <td><?php echo $h['fine'] > 0
                                        ? '<span class="text-danger fw-bold">$' . number_format($h->fine, 2) . '</span>'
                                        : '---'; ?></td>
                                <td>
                                    <?php if ($h['status'] === 'returned'): ?><span class="badge-returned">Returned</span>
                                    <?php elseif ($ov): ?><span class="badge-overdue">Overdue</span>
                                    <?php else: ?><span class="badge-issued">Borrowing</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No borrowing history.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>