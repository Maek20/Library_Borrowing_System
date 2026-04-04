<?php
require_once '../../init/init.php';
if (!isAdmin() && !isStudent()) redirect('login.php');

$today  = date('Y-m-d');
$filter = $_GET['filter'] ?? 'Borrow';

if (isAdmin()) {
    $records   = getAllIssues($db, $filter);
    $pageTitle = 'Borrowed Books — LibraryMS';
} else {
    $studentPk = (int)$_SESSION['student_id'];
    $records   = getBorrowByStudentId($db, $studentPk, $filter === 'all' ? 'all' : $filter);
    $pageTitle = 'My Books — LibraryMS';
}

include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-list-check me-2 <?php echo isAdmin() ? 'text-primary' : 'text-success'; ?>"></i>
        <?php echo isAdmin() ? 'Borrow List' : 'My Books'; ?>
    </h5>
    <?php if (isAdmin()): ?>
        <a href="create.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Borrow Book</a>
    <?php endif; ?>
</div>

<ul class="nav nav-pills mb-4 gap-1">
    <?php
    $tabs = isAdmin()
        ? [
            ['issued', 'book-open', 'Borrowing'],
            ['overdue', 'exclamation-triangle', 'Overdue'],
            ['returned', 'arrow-return-left', 'Returned books list']
        ]
        : [
            ['all', 'list', 'All'],
            ['issued', 'book-open', 'Borrowing'],
            ['overdue', 'exclamation-triangle', 'Overdue'],
            ['returned', 'arrow-return-left', 'Returned']
        ];
    foreach ($tabs as [$key, $icon, $label]): ?>
        <li class="nav-item">
            <a class="nav-link <?php echo $filter === $key ? 'active' : ''; ?>" href="?filter=<?php echo $key; ?>">
                <i class="bi bi-<?php echo $icon; ?> me-1"></i><?php echo $label; ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i><?php echo ucfirst($filter); ?> Records
        <span class="badge bg-primary ms-2"><?php echo count($records); ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="text-center">
                    <tr>
                        <th>#</th>
                        <?php if (isAdmin()): ?>
                            <th>Student</th>
                        <?php endif; ?>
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
                    <?php if ($records): $i = 1;
                        foreach ($records as $r):
                            $ov  = ($r['status'] === 'issued' && $r['due_date'] < $today);
                            $days = $ov ? (int)((strtotime($today) - strtotime($r['due_date'])) / 86400) : 0;
                            $est  = $days * FINE_PER_DAY; ?>
                            <tr class="<?php echo $ov ? 'table-danger' : ''; ?>">
                                <td>
                                    <?php echo $i++; ?>
                                </td>
                                <?php if (isAdmin()): ?>
                                    <td>
                                        <span class="fw-semibold">
                                            <?php echo e($r['full_name']); ?>
                                        </span>
                                    </td>
                                <?php endif; ?>
                                <td class="fw-semibold"><?php echo e($r['book_title']); ?></td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?php echo e($r['category_name']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo $r['issue_date']; ?>
                                </td>
                                <td>
                                    <?php echo $r['due_date']; ?>
                                    <?php if ($ov): ?><br>
                                        <small class="text-danger"><?php echo $days; ?>d overdue</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo $r['return_date'] ?: '---'; ?>
                                </td>
                                <td>
                                    <?php if ($r['fine'] > 0): ?>
                                        <span class="text-danger fw-bold">$
                                            <?php echo number_format($r['fine'], 2); ?>
                                        </span>
                                    <?php elseif ($ov): ?>
                                        <span class="text-danger">~$
                                            <?php echo number_format($est, 2); ?>
                                        </span>
                                    <?php else: ?>---<?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($r['status'] === 'returned'): ?>
                                        <span class="badge-returned">Returned</span>
                                    <?php elseif ($ov): ?><span class="badge-overdue">Overdue</span>
                                    <?php else: ?><span class="badge-issued">Borrowing</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="<?php echo isAdmin() ? 10 : 8; ?>" class="text-center py-5 text-muted">
                                <i class="bi bi-book fs-1 d-block mb-2"></i>No records found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>