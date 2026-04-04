<?php
require_once 'init/init.php';
if (isAdmin() || isStudent()) redirect('dashboard.php');

$error     = '';
$activeTab = (($_GET['role'] ?? '') === 'admin') ? 'admin' : 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Invalid request. Please try again.';
    } elseif (isset($_POST['admin_login'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        if (adminLogin($db, $username, $password))
            redirect('dashboard.php');
        $error     = adminExists($db, $username)
            ? 'password incorrect'
            : 'username invalid';
        $activeTab = 'admin';
    } elseif (isset($_POST['student_login'])) {
        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);
        $res = studentLogin($db, $email, $password);
        if ($res === 'ok') redirect('dashboard.php');
        $error = match ($res) {
            'blocked' => 'Your account has been blocked. Please contact admin.',
            'invalid' => studentExists($db, $email)
                ? 'Password is incorrect.'
                : 'No account found with that email.',
            default   => 'Login failed. Please try again.',
        };
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login — LibraryMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a237e 0%, #00695c 100%);
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding: 20px;
        }

        .login-wrap {
            width: 100%;
            max-width: 440px;
        }

        .logo {
            text-align: center;
            margin-bottom: 24px;
        }

        .logo i {
            font-size: 3.2rem;
            color: #ffd740;
        }

        .logo h2 {
            color: #fff;
            font-weight: 700;
            margin-top: 8px;
            font-size: 1.6rem;
        }

        .logo p {
            color: rgba(255, 255, 255, .65);
            font-size: .88rem;
            margin: 0;
        }

        .box {
            background: #fff;
            border-radius: 16px;
            padding: 34px 32px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .28);
        }

        .tab-pills {
            display: flex;
            background: #f3f4f6;
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 26px;
            gap: 4px;
        }

        .tab-pill {
            flex: 1;
            text-align: center;
            padding: 9px;
            border-radius: 8px;
            font-weight: 600;
            font-size: .875rem;
            color: #666;
            cursor: pointer;
            border: none;
            background: none;
            transition: .18s;
        }

        .tab-pill.active-student {
            background: #00695c;
            color: #fff;
            box-shadow: 0 2px 8px rgba(0, 105, 92, .3);
        }

        .tab-pill.active-admin {
            background: #1a237e;
            color: #fff;
            box-shadow: 0 2px 8px rgba(26, 35, 126, .3);
        }

        .tab-pane-custom {
            display: none;
        }

        .tab-pane-custom.show {
            display: block;
        }

        .form-control {
            border-radius: 0 8px 8px 0 !important;
            border: 1.5px solid #e0e0e0;
            padding: 10px 14px;
            font-size: .9rem;
        }

        .form-control:focus {
            border-color: #1a237e;
            box-shadow: 0 0 0 .18rem rgba(26, 35, 126, .14);
        }

        .input-group-text {
            border-radius: 8px 0 0 8px !important;
            border: 1.5px solid #e0e0e0;
            background: #f8f9fa;
        }

        .btn-login {
            width: 100%;
            padding: 11px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            font-size: .95rem;
        }

        .btn-student-login {
            background: linear-gradient(135deg, #00695c, #00897b);
            color: #fff;
        }

        .btn-student-login:hover {
            background: linear-gradient(135deg, #004d40, #00695c);
            color: #fff;
        }

        .btn-admin-login {
            background: linear-gradient(135deg, #1a237e, #3949ab);
            color: #fff;
        }

        .btn-admin-login:hover {
            background: linear-gradient(135deg, #0d1757, #1a237e);
            color: #fff;
        }

        .mb-field {
            margin-bottom: 14px;
        }

        label {
            font-weight: 600;
            font-size: .84rem;
            color: #444;
            display: block;
            margin-bottom: 5px;
        }

        .hint {
            text-align: center;
            margin-top: 14px;
            font-size: .73rem;
            color: #bbb;
        }

        .back-link {
            text-align: center;
            margin-top: 14px;
        }

        .back-link a {
            color: rgba(255, 255, 255, .85);
            font-size: .875rem;
            text-decoration: none;
        }

        .back-link a:hover {
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="login-wrap">
        <div class="logo">
            <i class="bi bi-book-half"></i>
            <h2>LibraryMS</h2>
            <p>Library Management System</p>
        </div>
        <div class="box">
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?php echo e($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Tab switcher -->
            <div class="tab-pills">
                <button class="tab-pill <?php echo $activeTab === 'student' ? 'active-student' : ''; ?>"
                    onclick="switchTab(this,'student')">
                    <i class="bi bi-person-graduation me-1"></i>Student
                </button>
                <button class="tab-pill <?php echo $activeTab === 'admin' ? 'active-admin' : ''; ?>"
                    onclick="switchTab(this,'admin')">
                    <i class="bi bi-shield-lock me-1"></i>Admin
                </button>
            </div>

            <!-- Student login -->
            <div id="pane-student" class="tab-pane-custom <?php echo $activeTab === 'student' ? 'show' : ''; ?>">
                <form method="POST">
                    <?php echo csrf(); ?>
                    <div class="mb-field">
                        <label>Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control"
                                placeholder="" required
                                value="<?php echo old('email'); ?>">
                        </div>
                    </div>
                    <div class="mb-field">
                        <label>Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control"
                                placeholder="" required>
                        </div>
                    </div>
                    <button type="submit" name="student_login" class="btn-login btn-student-login mt-1">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Student Login
                    </button>
                    <div class="back-link mt-3">
                        <a style="color: #00897b;" href="register.php"><i class="bi bi-person-plus me-1"></i>Register as Student</a>
                    </div>
                </form>
            </div>

            <!-- Admin login -->
            <div id="pane-admin" class="tab-pane-custom <?php echo $activeTab === 'admin' ? 'show' : ''; ?>">
                <form method="POST">
                    <?php echo csrf(); ?>
                    <div class="mb-field">
                        <label>Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control"
                                placeholder="" required
                                value="<?php echo old('username'); ?>">
                        </div>
                    </div>
                    <div class="mb-field">
                        <label>Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control"
                                placeholder="" required>
                        </div>
                    </div>
                    <button type="submit" name="admin_login" class="btn-login btn-admin-login mt-1">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Admin Login
                    </button>
                </form>
            </div>

        </div>

    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script>
        function switchTab(btn, tab) {
            document.querySelectorAll('.tab-pill').forEach(b => b.className = 'tab-pill');
            document.querySelectorAll('.tab-pane-custom').forEach(p => p.classList.remove('show'));
            btn.classList.add('active-' + tab);
            document.getElementById('pane-' + tab).classList.add('show');
        }
    </script>
</body>

</html>