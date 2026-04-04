<?php
require_once '../../init/init.php';
requireAdmin();

$search = trim($_GET['search'] ?? '');
$error = $success = '';

if (isset($_GET['block'])) {
    setStudentStatus($db, (int)$_GET['block'],   0);
    $success = 'Student blocked.';
}
if (isset($_GET['unblock'])) {
    setStudentStatus($db, (int)$_GET['unblock'], 1);
    $success = 'Student activated.';
}
if (isset($_GET['delete'])) {
    $r = deleteStudent($db, (int)$_GET['delete']);
    if ($r['ok']) $success = $r['msg'];
    else $error = $r['msg'];
}

$students  = getAllStudents($db, $search);
$pageTitle = 'Students — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-person-graduation me-2 text-primary"></i>Manage Students</h5>
    <a href="create.php" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i>Add Student</a>
</div>

<?php if ($success): echo alert('success', e($success));
endif; ?>
<?php if ($error):   echo alert('danger',  e($error));
endif; ?>

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control"
                    placeholder="Search name, email, student ID or mobile..."
                    value="<?php echo e($search); ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search me-1"></i>Search</button>
                <a href="list.php" class="btn btn-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-people me-2"></i>All Students
        <span class="badge bg-primary ms-2"><?php echo count($students); ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="text-center">
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody class="text-center">
                    <?php if ($students): $i = 1;
                        foreach ($students as $s): ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo e($s['student_id']); ?></span>
                                </td>
                                <td class="fw-semibold">
                                    <?php echo e($s['full_name']); ?>
                                </td>
                                <td>
                                    <?php echo e($s['email']); ?>
                                </td>
                                <td>
                                    <?php echo e($s['mobile'] ?: '—'); ?>
                                </td>
                                <td>
                                    <small>
                                        <?php echo date('d M Y', strtotime($s['created_at'])); ?>
                                    </small>
                                </td>
                                <td><?php echo $s['status'] ? '<span class="badge-active">Active</span>' : '<span class="badge-blocked">Blocked</span>'; ?></td>
                                <td>
                                    <?php if ($s['status']): ?>
                                        <a href="list.php?block=<?php echo $s['id']; ?>"
                                            class="btn btn-warning btn-sm swal-block"
                                            data-name="<?php echo htmlspecialchars($s['full_name']); ?>"
                                            title="Block">
                                            <i class="bi bi-slash-circle"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="list.php?unblock=<?php echo $s['id']; ?>"
                                            class="btn btn-success btn-sm swal-unblock"
                                            data-name="<?php echo htmlspecialchars($s['full_name']); ?>"
                                            title="Activate">
                                            <i class="bi bi-check-circle"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="view.php?id=<?php echo $s['id']; ?>" class="btn btn-info btn-sm text-white" title="History">
                                        <i class="bi bi-clock-history"></i></a>
                                    <a href="update.php?id=<?php echo $s['id']; ?>" class="btn btn-secondary btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i></a>
                                    <a href="list.php?delete=<?php echo $s['id']; ?>"
                                        class="btn btn-danger btn-sm swal-delete"
                                        data-name="<?php echo htmlspecialchars($s['full_name']); ?>"
                                        title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No students found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Delete
    document.querySelectorAll('.swal-delete').forEach(function(btn){
        btn.addEventListener('click', function(e){
            e.preventDefault();
            const url = this.href;
            const name = this.dataset.name;
            Swal.fire({
                title: 'Are you sure?',
                text: `Permanently delete this Student?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });

    // Block
    document.querySelectorAll('.swal-block').forEach(function(btn){
        btn.addEventListener('click', function(e){
            e.preventDefault();
            const url = this.href;
            const name = this.dataset.name;
            Swal.fire({
                title: 'Block student?',
                text: `Do you want to block this Student?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f0ad4e',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, block!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });

    // Unblock
    document.querySelectorAll('.swal-unblock').forEach(function(btn){
        btn.addEventListener('click', function(e){
            e.preventDefault();
            const url = this.href;
            const name = this.dataset.name;
            Swal.fire({
                title: 'Activate student?',
                text: `Do you want to activate ${name}?`,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, activate!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });

});
</script>