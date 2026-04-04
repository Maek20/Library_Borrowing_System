<?php
require_once 'init/init.php';
requireStudent();

$id      = (int)$_SESSION['student_id'];
$student = getStudentById($db, $id);
$flash   = null;
$error   = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    if (isset($_POST['update_profile'])) {
        $r = updateStudent($db, $id, ['full_name' => trim($_POST['full_name']), 'mobile' => trim($_POST['mobile'])]);
        if ($r['ok']) {
            $_SESSION['student_name'] = trim($_POST['full_name']);
            $success = $r['msg'];
        } else $error = $r['msg'];
        $student = getStudentById($db, $id);
    }
    if (isset($_POST['uploadPhoto']) && isset($_FILES['photo'])) {
        $photo = $_FILES['photo'];
        if (empty($photo['name'])) {
            $flash = ['type' => 'error', 'msg' => 'Please select a photo to upload!'];
        } else {
            try {
                if (changeProfile($photo)) {
                    $flash = ['type' => 'success', 'msg' => 'Profile image updated successfully!'];
                    $student = getStudentById($db, $id);
                } else {
                    $flash = ['type' => 'error', 'msg' => 'Failed to update profile image.'];
                }
            } catch (Exception $e) {
                $flash = ['type' => 'error', 'msg' => $e->getMessage()];
            }
        }
    }

    if (isset($_POST['deletePhoto'])) {
        deleteProfileImg();
        $flash   = ['type' => 'success', 'msg' => 'Profile photo removed success!'];
        $student = getStudentById($db, $id);
    }

    if (isset($_POST['change_password'])) {
        $r = changeStudentPassword($db, $id, $_POST);
        if ($r['ok']) $success = $r['msg'];
        else $error = $r['msg'];
    }
}

$pageTitle = 'My Profile — LibraryMS';
include 'includes/header.inc.php';
include 'includes/navbar.inc.php';
?>

<h5 class="fw-bold mb-4">
    <i class="bi bi-person-circle me-2 text-success"></i>My Profile
    <span class="badge-active"><?php echo e($student->student_id); ?></span>
    <span class="badge-active"><?php echo e($student->full_name); ?></span>
    <span class="badge-active"><?php echo e($student->email); ?></span>
</h5>

<?php if ($success): echo alert('success', e($success));
endif; ?>
<?php if ($error):   echo alert('danger',  e($error));
endif; ?>
<?php if ($flash):   echo alert($flash['type'] === 'success' ? 'success' : 'danger', $flash['msg']);
endif; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body py-4">
                <form method="post" action="profile.php" enctype="multipart/form-data" id="profileForm">
                    <?php echo csrf(); ?>
                    <div class="d-flex justify-content-center">
                        <input type="file" name="photo" id="profileUpload" hidden>
                        <label for="profileUpload" role="button">
                            <?php
                            $photo = 'assets/images/emptyuser.png';
                            if (!empty($student->photo) && file_exists(__DIR__ . '/' . $student->photo)) {
                                $photo = $student->photo;
                            }
                            ?>
                            <img id="previewImage"
                                src="<?php echo $photo; ?>"
                                class="rounded img-thumbnail"
                                style="max-width:200px">
                        </label>
                    </div>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <button type="submit" name="uploadPhoto" class="btn btn-success">Upload</button>
                        <button type="button" id="deleteBtn" class="btn btn-danger">Delete</button>
                    </div>
                </form>

                <hr class="my-3">
                <table class="table table-sm text-start mb-0 small">
                    <tr>
                        <th class="text-muted fw-normal border-0">Mobile</th>
                        <td class="border-0"><?php echo e($student->mobile ?: '—'); ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal border-0">Status</th>
                        <td class="border-0">
                            <?php echo $student->status ? '<span class="badge-active">Active</span>' : '<span class="badge-blocked">Blocked</span>'; ?>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal border-0">Since</th>
                        <td class="border-0"><?php echo date('d M Y', strtotime($student->created_at)); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-8 d-flex flex-column gap-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-2 text-success"></i>Edit Profile</div>
            <div class="card-body">
                <form method="POST">
                    <?php echo csrf(); ?>
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" required value="<?php echo e($student->full_name); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-muted small">(cannot change)</span></label>
                        <input type="email" class="form-control bg-light" value="<?php echo e($student->email); ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control" value="<?php echo e($student->mobile ?? ''); ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-success">
                        <i class="bi bi-save me-2"></i>Save Changes
                    </button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-key me-2 text-warning"></i>Change Password</div>
            <div class="card-body">
                <form method="POST">
                    <?php echo csrf(); ?>
                    <div class="mb-3">
                        <label class="form-label">Current Password <span class="text-danger">*</span></label>
                        <input type="password" name="old_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password <span class="text-danger">*</span></label>
                        <input type="password" name="new_password" class="form-control" required placeholder="Min 6 chars">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-warning">
                        <i class="bi bi-lock me-2"></i>Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.inc.php'; ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const uploadInput = document.getElementById("profileUpload");
        const previewImg = document.getElementById("previewImage");

        uploadInput.addEventListener("change", function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                if (!file.type.startsWith("image/")) {
                    Swal.fire("Error", "Please select a valid image!", "error");
                    return;
                }
                previewImg.src = URL.createObjectURL(file);
            }
        });

        document.getElementById("deleteBtn").addEventListener("click", function() {
            Swal.fire({
                title: "Delete profile photo?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById("profileForm");
                    const input = document.createElement("input");
                    input.type = "hidden";
                    input.name = "deletePhoto";
                    input.value = "1";
                    form.appendChild(input);
                    form.submit();
                }
            });
        });

    });
</script>