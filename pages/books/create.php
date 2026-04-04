<?php
require_once '../../init/init.php';
requireAdmin();
$error = $success = '';
$suggest = 'BK' . strtoupper(substr(md5(microtime()), 0, 5));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $r = createBook($db, [
        'book_id'     => trim($_POST['book_id']),
        'title'       => trim($_POST['title']),
        'author'      => trim($_POST['author']),
        'category_id' => (int)$_POST['category_id'],
        'isbn'        => trim($_POST['isbn'] ?? ''),
        'quantity'    => (int)$_POST['quantity'],
    ]);
    if ($r['ok']) $success = $r['msg']; else $error = $r['msg'];
}

$cats      = getCategories($db);
$pageTitle = 'Add Book — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Add New Book</h5>
    <a href="list.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<?php if ($success): echo alert('success', $success . ' <a href="list.php">View all</a>'); endif; ?>
<?php if ($error):   echo alert('danger',  e($error)); endif; ?>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-book me-2"></i>Book Details</div>
            <div class="card-body">
                <form method="POST">
                    <?php echo csrf(); ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Book ID <span class="text-danger">*</span></label>
                            <input type="text" name="book_id" class="form-control" required
                                   value="<?php echo old('book_id', $suggest); ?>" placeholder="e.g. BK001">
                            <div class="form-text">Must be unique</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control" min="1" required
                                   value="<?php echo old('quantity','1'); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required
                                   value="<?php echo old('title'); ?>" placeholder="Full book title">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Author <span class="text-danger">*</span></label>
                            <input type="text" name="author" class="form-control" required
                                   value="<?php echo old('author'); ?>" placeholder="Author name(s)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select</option>
                                <?php foreach ($cats as $c): ?>
                                <option value="<?php echo $c['id']; ?>"
                                    <?php echo ((int)old('category_id') === (int)$c['id']) ? 'selected' : ''; ?>>
                                    <?php echo e($c['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                      
                    </div>
                    <hr class="my-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Add Book</button>
                    <a href="list.php" class="btn btn-light ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>
