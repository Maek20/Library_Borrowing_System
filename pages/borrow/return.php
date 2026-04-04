<?php
require_once '../../init/init.php';
requireAdmin();

$error = $success = '';
$today         = date('Y-m-d');
$record        = null;
$searchResults = null;
$preload       = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_return']) && verifyCsrf()) {
    $r = returnIssue($db, (int)$_POST['record_id'], $_POST['return_date']);
    if ($r['ok']) { $success = $r['msg']; $preload = 0; }
    else            $error   = $r['msg'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_search'])) {
    $searchResults = searchIssues($db, trim($_POST['search_student'] ?? ''), trim($_POST['search_book'] ?? ''));
}

if ($preload) {
    $record = getBorrowById($db, $preload);
    if (!$record || $record->status !== 'issued') $record = null;
}

$pageTitle = 'Return Book — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-arrow-return-left me-2 text-primary"></i>Return Book</h5>
    <a href="list.php" class="btn btn-secondary btn-sm"><i class="bi bi-list-check me-1"></i>All Book List</a>
</div>

<?php if ($success): echo alert('success', $success); endif; ?>
<?php if ($error):   echo alert('danger',  e($error)); endif; ?>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-search me-2"></i>Find Borrowing Record</div>
            <div class="card-body">
                <form method="POST">
                    <?php echo csrf(); ?>
                    <div class="mb-3">
                        <label class="form-label">Student ID or Name</label>
                        <input type="text" name="search_student" class="form-control"
                               placeholder=""
                               value="<?php echo e($_POST['search_student'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Book ID or Title</label>
                        <input type="text" name="search_book" class="form-control"
                               placeholder=""
                               value="<?php echo e($_POST['search_book'] ?? ''); ?>">
                    </div>
                    <button type="submit" name="do_search" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Search
                    </button>
                </form>
            </div>
        </div>

        <?php if ($searchResults !== null): ?>
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-list me-2"></i>Results (<?php echo count($searchResults); ?>)</div>
            <?php if ($searchResults): foreach ($searchResults as $sr):
                $ov   = $sr['due_date'] < $today;
                $days = $ov ? (int)((strtotime($today) - strtotime($sr['due_date'])) / 86400) : 0;
            ?>
            <div class="p-3 border-bottom">
                <span class="fw-semibold">
                    <?php echo e($sr['full_name']); ?>
                </span>
                <span class="badge bg-secondary ms-1">
                    <?php echo e($sr['student_code']); ?>
                </span><br>
                <small class="text-muted">Title: <?php echo e($sr['book_title']); ?></small><br>
                <small>Return Date: <?php echo $sr['due_date']; ?>
                    <?php if ($ov): ?><span class="text-danger ms-1">(<?php echo $days; ?>d overdue)</span><?php endif; ?>
                </small>
                <a href="return.php?id=<?php echo $sr['id']; ?>" class="btn btn-success btn-sm w-100 mt-2">
                    <i class="bi bi-arrow-return-left me-1"></i>Process Return
                </a>
            </div>
            <?php endforeach; else: ?>
            <div class="p-3 text-center text-muted small">No active books found.</div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-7">
        <?php if ($record):
            $ov   = $record->due_date < $today;
            $days = $ov ? (int)((strtotime($today) - strtotime($record->due_date)) / 86400) : 0;
            $est  = round($days * FINE_PER_DAY, 2); ?>
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-arrow-return-left me-2"></i>Process Return
            </div>
            <div class="card-body">
                <table class="table table-sm mb-4">
                    <tr><th class="text-muted fw-normal" width="35%">Student</th>
                        <td><?php echo e($record->full_name); ?> <small class="text-muted">(<?php echo e($record->student_code); ?>)</small></td></tr>
                    <tr><th class="text-muted fw-normal">Book</th>
                        <td><?php echo e($record->book_title); ?> <small class="text-muted">(<?php echo e($record->book_code); ?>)</small></td></tr>
                    <tr><th class="text-muted fw-normal">From Date</th><td><?php echo $record->issue_date; ?></td></tr>
                    <tr><th class="text-muted fw-normal">End Date</th>
                        <td><?php echo $record->due_date; ?>
                            <?php if ($ov): ?><span class="badge bg-danger ms-2">OVERDUE</span><?php endif; ?></td></tr>
                    <?php if ($ov): ?>
                    <tr><th class="text-muted fw-normal">Estimated Fine</th>
                        <td class="text-danger fw-bold">
                            $<?php echo number_format($est, 2); ?>
                            <small class="text-muted">(<?php echo $days; ?> days × $<?php echo FINE_PER_DAY; ?>)</small>
                        </td></tr>
                    <?php endif; ?>
                </table>
                <form method="POST">
                    <?php echo csrf(); ?>
                    <input type="hidden" name="record_id" value="<?php echo $record->id; ?>">
                    <div class="mb-3">
                        <label class="form-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" name="return_date" class="form-control" required
                               value="<?php echo $today; ?>"
                               max="<?php echo $today; ?>"
                               min="<?php echo $record->issue_date; ?>">
                    </div>
                    <button type="submit" name="process_return" class="btn btn-success w-100 btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Confirm Return
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>
