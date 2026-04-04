<?php
// ── Book functions ────────────────────────────────────────────

function getAllBooks(mysqli $db, string $search = '', int $categoryId = 0): array {
    $sql = "SELECT b.*, c.name AS category_name
            FROM tbl_books b
            JOIN tbl_categories c ON c.id = b.category_id
            WHERE 1=1";

    $params = [];
    $types  = '';

    if ($search) {
        $sql   .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.book_id LIKE ?)";
        $like   = "%$search%";
        $params = [$like, $like, $like];
        $types .= 'sss';
    }
    if ($categoryId) {
        $sql   .= " AND b.category_id = ?";
        $params[] = $categoryId;
        $types   .= 'i';
    }
    $sql .= " ORDER BY b.title ASC";

    $query = $db->prepare($sql);
    if ($params) {
        $query->bind_param($types, ...$params);
    }
    $query->execute();
    $rows = $query->get_result()->fetch_all(MYSQLI_ASSOC);
    $query->close();
    return $rows;
}

function getBookById(mysqli $db, int $id): ?object {
    $query = $db->prepare(
        "SELECT b.*, c.name AS category_name
         FROM tbl_books b
         JOIN tbl_categories c ON c.id = b.category_id
         WHERE b.id = ?"
    );
    $query->bind_param('i', $id);
    $query->execute();
    $row = $query->get_result()->fetch_object();
    $query->close();
    return $row ?: null;
}

function createBook(mysqli $db, array $d): array {
    // Check unique book_id
    $query = $db->prepare("SELECT id FROM tbl_books WHERE book_id = ?");
    $query->bind_param('s', $d['book_id']);
    $query->execute();
    if ($query->get_result()->num_rows > 0) {
        $query->close();
        return ['ok' => false, 'msg' => 'Book ID already exists.'];
    }
    $query = $db->prepare("SELECT id FROM tbl_books WHERE title = ?");
    $query->bind_param('s', $d['title']);
    $query->execute();

    if ($query->get_result()->num_rows > 0) {
        $query->close();
        return ['ok' => false, 'msg' => 'Book title already exists.'];
    }
    $query->close();

    $query = $db->prepare(
        "INSERT INTO tbl_books (book_id, title, author, category_id, isbn, quantity, available)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $qty  = (int)$d['quantity'];
    $catId = (int)$d['category_id'];
    $isbn  = $d['isbn'] ?: null;
    $query->bind_param('sssisii', $d['book_id'], $d['title'], $d['author'], $catId, $isbn, $qty, $qty);
    $query->execute();
    $query->close();
    return ['ok' => true, 'msg' => 'Book added successfully.'];
}

function updateBook(mysqli $db, int $id, array $d): array {
    $b = getBookById($db, $id);
    if (!$b) return ['ok' => false, 'msg' => 'Book not found.'];

    $newAvail = max(0, $b->available + ((int)$d['quantity'] - $b->quantity));
    $catId    = (int)$d['category_id'];
    $qty      = (int)$d['quantity'];

    $query = $db->prepare("SELECT id FROM tbl_books WHERE title = ?");
    $query->bind_param('s', $d['title']);
    $query->execute();

    if ($query->get_result()->num_rows > 0) {
        $query->close();
        return ['ok' => false, 'msg' => 'Book title already exists.'];
    }
    $query->close();
    
    $query = $db->prepare(
        "UPDATE tbl_books SET title=?, author=?, category_id=?, isbn=?, quantity=?, available=? WHERE id=?"
    );
    $query->bind_param('ssisiii', $d['title'], $d['author'], $catId, $isbn, $qty, $newAvail, $id);
    $query->execute();
    $query->close();
    return ['ok' => true, 'msg' => 'Book updated successfully.'];
}

function deleteBook(mysqli $db, int $id): array {
    $b = getBookById($db, $id);
    if (!$b) return ['ok' => false, 'msg' => 'Book not found.'];

    $query = $db->prepare("SELECT id FROM tbl_issues WHERE book_id = ? AND status = 'issued'");
    $query->bind_param('i', $id);
    $query->execute();
    if ($query->get_result()->num_rows > 0) {
        $query->close();
        return ['ok' => false, 'msg' => 'Cannot delete — book is currently borrowed by student.'];
    }
    $query->close();

    $query = $db->prepare("DELETE FROM tbl_books WHERE id = ?");
    $query->bind_param('i', $id);
    $query->execute();
    $query->close();
    return ['ok' => true, 'msg' => 'Book deleted.'];
}

function getCategories(mysqli $db): array {
    return $db->query("SELECT * FROM tbl_categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
}

function bookStats(mysqli $db): object {
    $total = $db->query("SELECT COUNT(*) AS n FROM tbl_books")->fetch_object()->n;
    $avail = $db->query("SELECT COALESCE(SUM(available),0) AS n FROM tbl_books")->fetch_object()->n;
    return (object)['total' => $total, 'available' => $avail];
}
