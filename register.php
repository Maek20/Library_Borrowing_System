<?php
require_once 'init/init.php';
if (isAdmin() || isStudent()) redirect('dashboard.php');

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Invalid request. Please try again.';
    } else {
        $r = registerStudent($db, [
            'full_name'        => trim($_POST['full_name']),
            'email'            => trim($_POST['email']),
            'mobile'           => trim($_POST['mobile'] ?? ''),
            'password'         => $_POST['password'],
            'confirm_password' => $_POST['confirm_password'],
        ]);
        if ($r['ok']) $success = $r['msg'];
        else          $error   = $r['msg'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register — LibraryMS</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
<style>
body{min-height:100vh;display:flex;align-items:center;justify-content:center;
     background:linear-gradient(135deg,#00695c 0%,#1a237e 100%);
     font-family:'Segoe UI',system-ui,sans-serif;padding:20px;}
.wrap{width:100%;max-width:460px;}
.logo{text-align:center;margin-bottom:20px;}
.logo i{font-size:2.8rem;color:#ffd740;}
.logo h2{color:#fff;font-weight:700;margin-top:6px;}
.box{background:#fff;border-radius:16px;padding:32px;box-shadow:0 24px 60px rgba(0,0,0,.28);}
.box h5{font-weight:700;color:#00695c;margin-bottom:22px;}
.form-control{border-radius:0 8px 8px 0!important;border:1.5px solid #e0e0e0;padding:10px 14px;font-size:.9rem;}
.form-control:focus{border-color:#00695c;box-shadow:0 0 0 .18rem rgba(0,105,92,.14);}
.input-group-text{border-radius:8px 0 0 8px!important;border:1.5px solid #e0e0e0;background:#f8f9fa;}
.btn-reg{width:100%;padding:11px;border-radius:8px;font-weight:600;border:none;
         background:linear-gradient(135deg,#00695c,#00897b);color:#fff;font-size:.95rem;}
.btn-reg:hover{background:linear-gradient(135deg,#004d40,#00695c);color:#fff;}
label{font-weight:600;font-size:.84rem;color:#444;}
.back{text-align:center;margin-top:14px;}
.back a{color:rgba(255,255,255,.85);font-size:.875rem;text-decoration:none;}
.back a:hover{color:#fff;}
</style>
</head>
<body>
<div class="wrap">
    <div class="logo">
        <i class="bi bi-book-half"></i>
        <h2>LibraryMS</h2>
    </div>
    <div class="box">
        <h5><i class="bi bi-person-plus me-2"></i>Student Registration</h5>

        <?php if ($error): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span><?php echo e($error); ?></span>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo $success; ?></span>
        </div>
        <a href="login.php" class="btn-reg d-block text-center text-decoration-none py-2 mt-2">
            <i class="bi bi-box-arrow-in-right me-2"></i>Go to Login
        </a>

        <?php else: ?>
        <form method="POST">
            <?php echo csrf(); ?>
            <div class="mb-3">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="full_name" class="form-control" required
                           placeholder="full name" value="<?php echo old('full_name'); ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" required
                           placeholder="you@email.com" value="<?php echo old('email'); ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Mobile Number</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                    <input type="text" name="mobile" class="form-control"
                           placeholder="+855" value="<?php echo old('mobile'); ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control"
                           required placeholder="Min 6 characters">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="confirm_password" class="form-control"
                           required placeholder="Repeat password">
                </div>
            </div>
            <button type="submit" class="btn-reg mt-1">
                <i class="bi bi-person-check me-2"></i>Create Account
            </button>
        </form>
        <?php endif; ?>
    </div>
    <div class="back mt-3">
        <a href="login.php"><i class="bi bi-arrow-left me-1"></i>Back to Login</a>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
