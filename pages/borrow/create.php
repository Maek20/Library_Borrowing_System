<?php
require_once '../../init/init.php';
requireAdmin();

$error = $success = '';
$today      = date('Y-m-d');
$dueDefault = date('Y-m-d', strtotime('+14 days'));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $r = createBorrow($db, [
        'student_pk' => (int)$_POST['student_pk'],
        'book_pk'    => (int)$_POST['book_pk'],
        'issue_date' => $_POST['issue_date'],
        'due_date'   => $_POST['due_date'],
    ]);
    if ($r['ok']) $success = $r['msg']; else $error = $r['msg'];
}

$students = $db->query(
    "SELECT id, student_id, full_name FROM tbl_students WHERE status=1 ORDER BY full_name"
)->fetch_all(MYSQLI_ASSOC);

$books = $db->query(
    "SELECT b.id, b.book_id, b.title, b.available, c.name AS category_name
     FROM tbl_books b
     JOIN tbl_categories c ON c.id = b.category_id
     WHERE b.available > 0 ORDER BY b.title"
)->fetch_all(MYSQLI_ASSOC);

$stats = issueStats($db);
$avail = $db->query("SELECT COALESCE(SUM(available),0) AS n FROM tbl_books")->fetch_object()->n;

$pageTitle = 'Issue Book — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-hand-index-thumb me-2 text-primary"></i>Borrow Book</h5>
    <a href="list.php" class="btn btn-secondary btn-sm"><i class="bi bi-list-check me-1"></i>View Books List</a>
</div>

<?php if ($success): echo alert('success', $success); endif; ?>
<?php if ($error):   echo alert('danger',  e($error)); endif; ?>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2"></i>Borrow Details</div>
            <div class="card-body">
                <form method="POST">
                    <?php echo csrf(); ?>
                    <div class="mb-3">
                        <label class="form-label">Student <span class="text-danger">*</span></label>
                        <select name="student_pk" class="form-select" required>
                            <option value="">Select Active Student</option>
                            <?php foreach ($students as $s): ?>
                            <option value="<?php echo $s['id']; ?>"
                                <?php echo ((int)($_POST['student_pk'] ?? 0) === (int)$s['id']) ? 'selected' : ''; ?>>
                                <?php echo e($s['student_id']. ' | ' . $s['full_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Book <span class="text-danger">*</span></label>
                        <select name="book_pk" class="form-select" required>
                            <option value="">Select Available Book</option>
                            <?php foreach ($books as $b): ?>
                            <option value="<?php echo $b['id']; ?>"
                                <?php echo ((int)($_POST['book_pk'] ?? 0) === (int)$b['id']) ? 'selected' : ''; ?>>
                                <?php echo e($b['title'] . ' (' . $b['available'] . ' available)'); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">From <span class="text-danger">*</span></label>
                            <input type="date" name="issue_date" class="form-control" required
                                   max="<?php echo $today; ?>"
                                   value="<?php echo $_POST['issue_date'] ?? $today; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">To <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" class="form-control" required
                                   min="<?php echo $today; ?>"
                                   value="<?php echo $_POST['due_date'] ?? $dueDefault; ?>">
                        </div>
                    </div>
                    <hr class="my-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-hand-index-thumb me-2"></i>Borrow
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>
