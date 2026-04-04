<?php
require_once '../../init/init.php';
requireAdmin();

$id   = (int)($_GET['id'] ?? 0);
$book = getBookById($db, $id);
if (!$book) redirect('pages/books/list.php');

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    $r = updateBook($db, $id, [
        'title'       => trim($_POST['title']),
        'author'      => trim($_POST['author']),
        'category_id' => (int)$_POST['category_id'],
        'quantity'    => (int)$_POST['quantity'],
    ]);
    if ($r['ok']) {
        $success = $r['msg'];
        $book = getBookById($db, $id);
    } else            $error   = $r['msg'];
}

$cats      = getCategories($db);
$pageTitle = 'Edit Book — LibraryMS';
include '../../includes/header.inc.php';
include '../../includes/navbar.inc.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Book</h5>
    <a href="list.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<?php if ($success): echo alert('success', e($success));
endif; ?>
<?php if ($error):   echo alert('danger',  e($error));
endif; ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-book me-2"></i>Editing: <strong><?php echo e($book->title); ?></strong>
        <span class="badge bg-secondary ms-2"><?php echo e($book->book_id); ?></span>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf(); ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Book ID <span class="text-muted small">(read-only)</span></label>
                    <input type="text" class="form-control bg-light" value="<?php echo e($book->book_id); ?>" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="quantity" class="form-control" min="1" required value="<?php echo $book->quantity; ?>">
                    <div class="form-text">Currently available: <strong><?php echo $book->available; ?></strong></div>
                </div>
                <div class="col-12">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required value="<?php echo e($book->title); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Author <span class="text-danger">*</span></label>
                    <input type="text" name="author" class="form-control" required value="<?php echo e($book->author); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select</option>
                        <?php foreach ($cats as $c): ?>
                            <option value="<?php echo $c['id']; ?>"
                                <?php echo (old('category_id') === $c['id']) ? 'selected' : ''; ?>>
                                <?php echo $c['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <hr class="my-4">
            <button type="submit" class="btn btn-warning"><i class="bi bi-save me-2"></i>Update Book</button>
            <a href="list.php" class="btn btn-light ms-2">Cancel</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.inc.php'; ?>