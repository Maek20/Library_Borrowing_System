<?php
require_once 'init/init.php';
if (!isAdmin() && !isStudent()) redirect('login.php');

$pageTitle = 'Dashboard — LibraryMS';
$today     = date('Y-m-d');

if (isAdmin()) {
    $books   = bookStats($db);
    $studs   = studentStats($db);
    $issues  = issueStats($db);
    $recent  = $db->query(
        "SELECT i.*, s.student_id AS student_code, s.full_name, b.title AS book_title
         FROM tbl_issues i
         JOIN tbl_students s ON s.id = i.student_id
         JOIN tbl_books b    ON b.id = i.book_id
         ORDER BY i.created_at DESC LIMIT 6"
    )->fetch_all(MYSQLI_ASSOC);
} else {
    $studentPk = (int)$_SESSION['student_id'];
    $stats     = studentIssueStats($db, $studentPk);
    $active    = getBorrowByStudentId($db, $studentPk, 'issued');
}

include 'includes/header.inc.php';
include 'includes/navbar.inc.php';
?>

<?php if (isAdmin()): ?>
    <div class="mb-4">
        <h5 class="fw-bold mb-0">Dashboard Overview</h5>
        <p class="text-muted small mb-0">Welcome back, <strong><?php echo e($_SESSION['admin_user']); ?></strong>!</p>
    </div>

    <div class="row g-3 mb-4">
        <?php
        $cards = [
            ['Total Books',      $books->total,                  'bi-book',                 'linear-gradient(135deg,#1a237e,#3949ab)'],
            ['Available Books',  $books->available,              'bi-check-circle',         'linear-gradient(135deg,#00695c,#00897b)'],
            ['Active Students',  $studs->active,                 'bi-person-graduation',    'linear-gradient(135deg,#e65100,#f57c00)'],
            ['Currently Issued', $issues->issued,                'bi-hand-index-thumb',     'linear-gradient(135deg,#4a148c,#7b1fa2)'],
            ['Overdue Books',    $issues->overdue,               'bi-exclamation-triangle', 'linear-gradient(135deg,#b71c1c,#c62828)'],
            ['Total Fines ($)',  number_format($issues->fines, 2), 'bi-currency-dollar',      'linear-gradient(135deg,#1b5e20,#388e3c)'],
        ];
        foreach ($cards as [$lbl, $val, $ic, $bg]): ?>
            <div class="col-md-4 col-sm-6">
                <div class="stat-card" style="background:<?php echo $bg; ?>;">
                    <div>
                        <div class="num"><?php echo $val; ?></div>
                        <div class="lbl"><?php echo $lbl; ?></div>
                    </div>
                    <i class="bi <?php echo $ic; ?> icon"></i>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-clock-history me-2 text-primary"></i>Activity</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size:.85rem;">
                            <thead class="text-center">
                                <tr>
                                    <th>Student</th>
                                    <th>Book</th>
                                    <th>From Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php if ($recent): foreach ($recent as $r):
                                        $ov = ($r['status'] === 'issued' && $r['due_date'] < $today); ?>
                                        <tr>
                                            <td><?php echo e($r['full_name']); ?>
                                            </td>
                                            <td class="fw-semibold"><?php echo e($r['book_title']); ?></td>
                                            <td><?php echo $r['issue_date']; ?></td>
                                            <td><?php echo $r['due_date']; ?></td>
                                            <td>
                                                <?php if ($r['status'] === 'returned'): ?><span class="badge-returned">Returned</span>
                                                <?php elseif ($ov): ?><span class="badge-overdue">Overdue</span>
                                                <?php else: ?><span class="badge-issued">Borrowing</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach;
                                else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No activity yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Welcome, <?php echo e($_SESSION['student_name']); ?>!</h5>
        <p class="text-muted small mb-0">Student ID: <strong><?php echo e($_SESSION['student_sid']); ?></strong></p>
    </div>

    <?php if ($stats->overdue > 0): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>You have <strong><?php echo $stats->overdue; ?> overdue book(s)</strong>. Return them to avoid extra fines.</span>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <?php foreach (
            [
                ['Borrowing',  $stats->issued,   '#1565c0'],
                ['Returned',  $stats->returned, '#00695c'],
                ['Overdue',   $stats->overdue,  '#b71c1c'],
                ['Fines ($)', number_format($stats->fines, 2), '#e65100'],
            ] as [$l, $v, $c]
        ): ?>
            <div class="col-6 col-md-3">
                <div class="card text-center py-3" style="border-top:4px solid <?php echo $c; ?>;">
                    <div class="fw-bold" style="font-size:1.7rem;color:<?php echo $c; ?>;"><?php echo $v; ?></div>
                    <div class="text-muted small"><?php echo $l; ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-bookmark me-2 text-success"></i>Currently Borrowed</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size:.85rem;">
                            <thead class="text-center">
                                <tr>
                                    <th>Book</th>
                                    <th>Category</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php if ($active): foreach ($active as $r):
                                        $ov   = $r['due_date'] < $today;
                                        $days = $ov
                                            ? (int)((strtotime($today) - strtotime($r['due_date'])) / 86400)
                                            : (int)((strtotime($r['due_date']) - strtotime($today)) / 86400); ?>
                                        <tr class="<?php echo $ov ? 'table-danger' : ''; ?>">
                                            <td>
                                                <span class="fw-semibold">
                                                    <?php echo e($r['book_title']); ?></span><br>
                                            </td>
                                            <td><span class="badge bg-info text-dark small"><?php echo e($r['category_name']); ?></span></td>
                                            <td><?php echo $r['due_date']; ?><br>
                                                <small class="<?php echo $ov ? 'text-danger' : 'text-success'; ?>">
                                                    <?php echo $ov ? "$days days overdue" : "$days days left"; ?>
                                                </small>
                                            </td>
                                            <td><?php echo $ov ? '<span class="badge-overdue">Overdue</span>' : '<span class="badge-issued">borrowing</span>'; ?></td>
                                        </tr>
                                    <?php endforeach;
                                else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="bi bi-book fs-2 d-block mb-2"></i>No books currently borrowed.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.inc.php'; ?>