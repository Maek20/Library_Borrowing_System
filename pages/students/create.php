<?php
require_once '../../init/init.php';
requireAdmin();
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $r = registerStudent($db, [
        'full_name'        => trim($_POST['full_name']),
        'email'            => trim($_POST['email']),
        'mobile'           => trim($_POST['mobile'] ?? ''),
        'password'         => $_POST['password'],
        'confirm_password' => $_POST['password'],
    ]);
    if ($r['ok']) $success = $r['msg']; else $error = $r['msg'];
}

$pageTitle = 'Add Student — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-person-plus me-2 text-primary"></i>Add Student</h5>
    <a href="list.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<?php if ($success): echo alert('success', $success); endif; ?>
<?php if ($error):   echo alert('danger',  e($error)); endif; ?>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-person me-2"></i>Student Details</div>
            <div class="card-body">
                <form method="POST">
                    <?php echo csrf(); ?>
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" required
                               value="<?php echo old('full_name'); ?>" placeholder="Full name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required
                               value="<?php echo old('email'); ?>" placeholder="email@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control"
                               value="<?php echo old('mobile'); ?>" placeholder="+855">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required placeholder="Min 6 characters">
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-person-plus me-2"></i>Add Student</button>
                    <a href="list.php" class="btn btn-light ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>
