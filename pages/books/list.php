<?php
require_once '../../init/init.php';
if (!isAdmin() && !isStudent()) redirect('login.php');

$search     = trim($_GET['search']       ?? '');
$categoryId = (int)($_GET['category_id'] ?? 0);
$books      = getAllBooks($db, $search, $categoryId);
$cats       = getCategories($db);
$error = $success = '';

if (isAdmin() && isset($_GET['delete'])) {
    $r       = deleteBook($db, (int)$_GET['delete']);
    $error   = $r['ok'] ? '' : $r['msg'];
    $success = $r['ok'] ? $r['msg'] : '';
    $books   = getAllBooks($db, $search, $categoryId);
}

$pageTitle = 'Books — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-book me-2 <?php echo isAdmin() ? 'text-primary' : 'text-success'; ?>"></i>
        <?php echo isAdmin() ? 'Manage Books' : 'Browse Books'; ?>
    </h5>
    <?php if (isAdmin()): ?>
        <a href="create.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Book</a>
    <?php endif; ?>
</div>

<?php if ($success): echo alert('success', e($success));
endif; ?>
<?php if ($error):   echo alert('danger',  e($error));
endif; ?>

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-7">
                <input type="text" name="search" class="form-control"
                    placeholder="Search title, author or book ID..."
                    value="<?php echo e($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select" onchange="this.form.submit()">
                    <option value="0">All Categories</option>
                    <?php foreach ($cats as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $categoryId === (int)$c['id'] ? 'selected' : ''; ?>>
                            <?php echo e($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="list.php" class="btn btn-secondary flex-fill"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<?php if (isAdmin()): ?>
    <div class="card">
        <div class="card-header">
            <i class="bi bi-table me-2"></i>All Books
            <span class="badge bg-primary ms-2"><?php echo count($books); ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Book ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Qty</th>
                            <th>Available</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($books): $i = 1;
                            foreach ($books as $b): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><span class="badge bg-secondary"><?php echo e($b['book_id']); ?></span></td>
                                    <td class="fw-semibold"><?php echo e($b['title']); ?></td>
                                    <td><?php echo e($b['author']); ?></td>
                                    <td><span class="badge bg-info text-dark"><?php echo e($b['category_name']); ?></span></td>
                                    <td><?php echo $b['quantity']; ?></td>
                                    <td>
                                        <?php if ($b['available'] > 0): ?>
                                            <span class="badge-active"><?php echo $b['available']; ?> avail.</span>
                                        <?php else: ?>
                                            <span class="badge-blocked">Out of stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="update.php?id=<?php echo $b['id']; ?>"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <button onclick="deleteBook(<?php echo $b['id']; ?>)"
                                            class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">No books found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="row g-3">
        <?php
        $palette = ['#1a237e', '#00695c', '#e65100', '#4a148c', '#880e4f', '#1b5e20', '#0d47a1', '#b71c1c'];
        if ($books): foreach ($books as $b):
                $col = $palette[abs(crc32($b['category_name'])) % count($palette)];
        ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card h-100" style="border-radius:12px;overflow:hidden;">
                        <div style="height:5px;background:<?php echo $col; ?>;"></div>
                        <div class="text-center py-3" style="background:
                            <?php echo $col; ?>12;">
                            <div style="width:52px;height:70px;background:
                                    <?php echo $col; ?>;border-radius:4px;
                                        display:inline-flex;align-items:center;justify-content:center;
                                        box-shadow:2px 4px 12px 
                                            <?php echo $col; ?>55;">
                                <i class="bi bi-book text-white fs-4"></i>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column" style="font-size:.875rem;">
                            <h6 class="fw-bold mb-1"><?php echo e($b['title']); ?></h6>
                            <p class="text-muted mb-2 small"><i class="bi bi-person-lines-fill me-1"></i><?php echo e($b['author']); ?></p>
                            <span class="badge mb-2 align-self-start"
                                style="background:<?php echo $col; ?>20;color:<?php echo $col; ?>;font-size:.72rem;">
                                <?php echo e($b['category_name']); ?>
                            </span>
                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                <small class="text-muted">ID: <strong><?php echo e($b['book_id']); ?></strong></small>
                                <?php if ($b['available'] > 0): ?>
                                    <span style="background:#d1e7dd;color:#0a3622;padding:3px 9px;border-radius:20px;font-size:.72rem;">
                                        <i class="bi bi-check-circle me-1"></i><?php echo $b['available']; ?> avail.
                                    </span>
                                <?php else: ?>
                                    <span style="background:#f8d7da;color:#58151c;padding:3px 9px;border-radius:20px;font-size:.72rem;">
                                        <i class="bi bi-x-circle me-1"></i>Unavailable
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach;
        else: ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5 text-muted">
                        <i class="bi bi-search fs-1 d-block mb-3"></i>No books found. <a href="list.php">Clear filters</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include '../../includes/footer.inc.php'; ?>

<script>
    function deleteBook(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to recover this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "list.php?delete=" + id;
            }
        });
    }
</script>