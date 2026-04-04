<?php
// ── Issue functions ───────────────────────────────────────────

/** Reusable SELECT with all JOINs */
function _issueSelect(): string {
    return "SELECT i.*,
                   s.student_id AS student_code, s.full_name,
                   b.book_id    AS book_code,    b.title AS book_title,
                   c.name       AS category_name
            FROM tbl_issues i
            JOIN tbl_students   s ON s.id = i.student_id
            JOIN tbl_books      b ON b.id = i.book_id
            JOIN tbl_categories c ON c.id = b.category_id";
}

function getAllIssues(mysqli $db, string $filter = 'issued'): array {
    $sql = _issueSelect() . " WHERE 1=1";
    if ($filter === 'returned') $sql .= " AND i.status = 'returned'";
    elseif ($filter === 'overdue') $sql .= " AND i.status = 'issued' AND i.due_date < CURDATE()";
    else $sql .= " AND i.status = 'issued'";
    $sql .= " ORDER BY i.created_at DESC";
    return $db->query($sql)->fetch_all(MYSQLI_ASSOC);
}

function getBorrowByStudentId(mysqli $db, int $studentPk, string $filter = 'all'): array {
    $sql = _issueSelect() . " WHERE i.student_id = ?";
    if ($filter === 'issued')   $sql .= " AND i.status = 'issued'";
    if ($filter === 'returned') $sql .= " AND i.status = 'returned'";
    if ($filter === 'overdue')  $sql .= " AND i.status = 'issued' AND i.due_date < CURDATE()";
    $sql .= " ORDER BY i.created_at DESC";

    $query = $db->prepare($sql);
    $query->bind_param('i', $studentPk);
    $query->execute();
    $rows = $query->get_result()->fetch_all(MYSQLI_ASSOC);
    $query->close();
    return $rows;
}

function getBorrowById(mysqli $db, int $id): ?object {
    $query = $db->prepare(_issueSelect() . " WHERE i.id = ?");
    $query->bind_param('i', $id);
    $query->execute();
    $row = $query->get_result()->fetch_object();
    $query->close();
    return $row ?: null;
}

function createBorrow(mysqli $db, array $d): array {
    $studentPk = (int)$d['student_pk'];
    $bookPk    = (int)$d['book_pk'];

    // Validate student
    $query = $db->prepare("SELECT id, status FROM tbl_students WHERE id = ?");
    $query->bind_param('i', $studentPk);
    $query->execute();
    $s = $query->get_result()->fetch_object();
    $query->close();
    if (!$s)         return ['ok' => false, 'msg' => 'Student not found.'];
    if (!$s->status) return ['ok' => false, 'msg' => 'Student account is blocked.'];

    // Validate book
    $query = $db->prepare("SELECT id, title, available FROM tbl_books WHERE id = ?");
    $query->bind_param('i', $bookPk);
    $query->execute();
    $b = $query->get_result()->fetch_object();
    $query->close();
    if (!$b)               return ['ok' => false, 'msg' => 'Book not found.'];
    if ($b->available < 1) return ['ok' => false, 'msg' => 'No copies currently available.'];

    // Duplicate check
    $query = $db->prepare(
        "SELECT id FROM tbl_issues WHERE student_id = ? AND book_id = ? AND status = 'issued'"
    );
    $query->bind_param('ii', $studentPk, $bookPk);
    $query->execute();
    $dup = $query->get_result()->num_rows;
    $query->close();
    if ($dup > 0) return ['ok' => false, 'msg' => 'Student already has this book borrowed.'];

    if ($d['due_date'] <= $d['issue_date'])
        return ['ok' => false, 'msg' => 'Due date must be after issue date.'];

    // Insert issue record
    $query = $db->prepare(
        "INSERT INTO tbl_issues (student_id, book_id, issue_date, due_date) VALUES (?, ?, ?, ?)"
    );
    $query->bind_param('iiss', $studentPk, $bookPk, $d['issue_date'], $d['due_date']);
    $query->execute();
    $query->close();

    // Decrement available count
    $query = $db->prepare("UPDATE tbl_books SET available = available - 1 WHERE id = ?");
    $query->bind_param('i', $bookPk);
    $query->execute();
    $query->close();

    return ['ok' => true, 'msg' => "Book '<strong>" . htmlspecialchars($b->title) . "</strong>' Borrowed successfully."];
}

function returnIssue(mysqli $db, int $id, string $returnDate): array {
    $issue = getBorrowById($db, $id);
    if (!$issue || $issue->status !== 'issued')
        return ['ok' => false, 'msg' => 'Record not found or already returned.'];

    $fine = 0.0;
    if ($returnDate > $issue->due_date) {
        $days = (int)((strtotime($returnDate) - strtotime($issue->due_date)) / 86400);
        $fine = round($days * FINE_PER_DAY, 2);
    }

    $query = $db->prepare(
        "UPDATE tbl_issues SET status = 'returned', return_date = ?, fine = ? WHERE id = ?"
    );
    $query->bind_param('sdi', $returnDate, $fine, $id);
    $query->execute();
    $query->close();

    // Restore book availability via FK integer PK
    $query = $db->prepare("UPDATE tbl_books SET available = available + 1 WHERE id = ?");
    $query->bind_param('i', $issue->book_id);
    $query->execute();
    $query->close();

    $msg = 'Book returned successfully.';
    if ($fine > 0) $msg .= " Fine collected: <strong>$" . number_format($fine, 2) . "</strong>";
    return ['ok' => true, 'msg' => $msg];
}

function searchIssues(mysqli $db, string $sk, string $bk): array {
    $sql    = _issueSelect() . " WHERE i.status = 'issued'";
    $params = [];
    $types  = '';

    if ($sk) {
        $sql   .= " AND (s.student_id LIKE ? OR s.full_name LIKE ?)";
        $like   = "%$sk%";
        $params[] = $like;
        $params[] = $like;
        $types   .= 'ss';
    }
    if ($bk) {
        $sql   .= " AND (b.book_id LIKE ? OR b.title LIKE ?)";
        $like   = "%$bk%";
        $params[] = $like;
        $params[] = $like;
        $types   .= 'ss';
    }

    $query = $db->prepare($sql);
    if ($params) $query->bind_param($types, ...$params);
    $query->execute();
    $rows = $query->get_result()->fetch_all(MYSQLI_ASSOC);
    $query->close();
    return $rows;
}

function issueStats(mysqli $db): object {
    $issued   = $db->query("SELECT COUNT(*) AS n FROM tbl_issues WHERE status='issued'")->fetch_object()->n;
    $returned = $db->query("SELECT COUNT(*) AS n FROM tbl_issues WHERE status='returned'")->fetch_object()->n;
    $overdue  = $db->query("SELECT COUNT(*) AS n FROM tbl_issues WHERE status='issued' AND due_date < CURDATE()")->fetch_object()->n;
    $fines    = $db->query("SELECT COALESCE(SUM(fine),0) AS n FROM tbl_issues")->fetch_object()->n;
    return (object)compact('issued', 'returned', 'overdue', 'fines');
}

function studentIssueStats(mysqli $db, int $studentPk): object {
    $query = $db->prepare(
        "SELECT COUNT(*) AS total,
                SUM(status='issued')  AS issued,
                SUM(status='returned') AS returned,
                SUM(status='issued' AND due_date < CURDATE()) AS overdue,
                COALESCE(SUM(fine),0) AS fines
         FROM tbl_issues WHERE student_id = ?"
    );
    $query->bind_param('i', $studentPk);
    $query->execute();
    $row = $query->get_result()->fetch_object();
    $query->close();
    return $row;
}
