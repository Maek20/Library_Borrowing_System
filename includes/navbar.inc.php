<?php
$cp  = basename($_SERVER['PHP_SELF']);
$dir = basename(dirname($_SERVER['PHP_SELF']));

if (isAdmin()): ?>
<!-- ═══ ADMIN SIDEBAR ═══ -->
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-book-half"></i> LibraryMS
    </div>
    <nav class="flex-grow-1 mt-1">
        <a href="<?php echo BASE_URL; ?>dashboard.php"
           class="nav-link <?php echo $cp==='dashboard.php'?'active':''; ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?php echo BASE_URL; ?>pages/books/list.php"
           class="nav-link <?php echo ($dir==='books'&&$cp==='list.php')?'active':''; ?>">
            <i class="bi bi-book"></i> All Books
        </a>
        <a href="<?php echo BASE_URL; ?>pages/books/create.php"
           class="nav-link <?php echo ($dir==='books'&&$cp==='create.php')?'active':''; ?>">
            <i class="bi bi-plus-circle"></i> Add Book
        </a>
        <a href="<?php echo BASE_URL; ?>pages/students/list.php"
           class="nav-link <?php echo ($dir==='students'&&$cp==='list.php')?'active':''; ?>">
            <i class="bi bi-person"></i> All Students
        </a>
        <a href="<?php echo BASE_URL; ?>pages/students/create.php"
           class="nav-link <?php echo ($dir==='students'&&$cp==='create.php')?'active':''; ?>">
            <i class="bi bi-person-plus"></i> Add Student
        </a>
        <a href="<?php echo BASE_URL; ?>pages/borrow/create.php"
           class="nav-link <?php echo ($dir==='borrow'&&$cp==='create.php')?'active':''; ?>">
            <i class="bi bi-hand-index-thumb"></i>Assign Borrow Book
        </a>
        <a href="<?php echo BASE_URL; ?>pages/borrow/list.php"
           class="nav-link <?php echo ($dir==='borrow'&&$cp==='list.php')?'active':''; ?>">
            <i class="bi bi-list-check"></i> Borrow Books List
        </a>
        <a href="<?php echo BASE_URL; ?>pages/borrow/return.php"
           class="nav-link <?php echo ($dir==='borrow'&&$cp==='return.php')?'active':''; ?>">
            <i class="bi bi-arrow-return-left"></i> Return Book
        </a>
        <div class="sidebar-section">Account</div>
        <a href="<?php echo BASE_URL; ?>logout.php" class="nav-link">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <span class="page-title">
            <i class="bi bi-book-half text-warning me-2"></i>Library Management System
        </span>
        <div class="d-flex align-items-center gap-3" style="font-size:.85rem;color:#777;">
            <span><i class="bi bi-person-circle me-1"></i><?php echo e($_SESSION['admin_user']); ?></span>
            <a href="<?php echo BASE_URL; ?>logout.php" class="text-danger text-decoration-none">
                <i class="bi bi-box-arrow-left me-1"></i>Logout
            </a>
        </div>
    </div>
    <div class="content-area">

<?php elseif (isStudent()): ?>
<!-- ═══ STUDENT TOPBAR ═══ -->
<nav class="navbar navbar-expand-lg student-navbar">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>dashboard.php">
            <i class="bi bi-book-half me-1"></i>LibraryMS
        </a>
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#snav"
                style="color:rgba(255,255,255,.8);">
            <i class="bi bi-list" style="font-size:1.4rem;"></i>
        </button>
        <div class="collapse navbar-collapse" id="snav">
            <ul class="navbar-nav me-auto gap-1 mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo $cp==='dashboard.php'?'active':''; ?>"
                       href="<?php echo BASE_URL; ?>dashboard.php">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($dir==='books'&&$cp==='list.php')?'active':''; ?>"
                       href="<?php echo BASE_URL; ?>pages/books/list.php">
                        <i class="bi bi-book me-1"></i>Browse Books
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($dir==='borrow'&&$cp==='list.php')?'active':''; ?>"
                       href="<?php echo BASE_URL; ?>pages/borrow/list.php">
                        <i class="bi bi-bookmark me-1"></i>My Books
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $cp==='profile.php'?'active':''; ?>"
                       href="<?php echo BASE_URL; ?>profile.php">
                        <i class="bi bi-person me-1"></i>Profile
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>logout.php">
                        <i class="bi bi-box-arrow-left me-1"></i>
                        Logout (<?php echo e($_SESSION['student_name']); ?>)
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="student-area">
<?php endif; ?>
