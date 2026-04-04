<?php
require_once '../../init/init.php';
requireAdmin();

$id      = (int)($_GET['id'] ?? 0);
$student = getStudentById($db, $id);
if (!$student) redirect('pages/students/list.php');

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $r = updateStudent($db, $id, ['full_name' => trim($_POST['full_name']), 'mobile' => trim($_POST['mobile'] ?? '')]);
    if ($r['ok']) { $success = $r['msg']; $student = getStudentById($db, $id); }
    else            $error   = $r['msg'];
}

$pageTitle = 'Edit Student — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-person-gear me-2 text-warning"></i>Edit Student</h5>
    <a href="list.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<?php if ($success): echo alert('success', e($success)); endif; ?>
<?php if ($error):   echo alert('danger',  e($error));   endif; ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-person me-2"></i><?php echo e($student->full_name); ?>
        <span class="badge bg-secondary ms-2"><?php echo e($student->student_id); ?></span>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf(); ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" required value="<?php echo e($student->full_name); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mobile</label>
                    <input type="text" name="mobile" class="form-control" value="<?php echo e($student->mobile ?? ''); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Email <span class="text-muted small">(cannot change)</span></label>
                    <input type="email" class="form-control bg-light" value="<?php echo e($student->email); ?>" disabled>
                </div>
            </div>
            <hr class="my-4">
            <button type="submit" class="btn btn-warning"><i class="bi bi-save me-2"></i>Save Changes</button>
            <a href="list.php" class="btn btn-light ms-2">Cancel</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>
