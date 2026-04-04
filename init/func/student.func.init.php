<?php
// ── Student functions ─────────────────────────────────────────

function getAllStudents(mysqli $db, string $search = ''): array {
    $sql    = "SELECT * FROM tbl_students WHERE 1=1";
    $params = [];
    $types  = '';

    if ($search) {
        $sql   .= " AND (full_name LIKE ? OR email LIKE ? OR student_id LIKE ? OR mobile LIKE ?)";
        $like   = "%$search%";
        $params = [$like, $like, $like, $like];
        $types  = 'ssss';
    }
    $sql .= " ORDER BY created_at DESC";

    $query = $db->prepare($sql);
    if ($params) $query->bind_param($types, ...$params);
    $query->execute();
    $rows = $query->get_result()->fetch_all(MYSQLI_ASSOC);
    $query->close();
    return $rows;
}

function getStudentById(mysqli $db, int $id): ?object {
    $query = $db->prepare("SELECT * FROM tbl_students WHERE id = ?");
    $query->bind_param('i', $id);
    $query->execute();
    $row = $query->get_result()->fetch_object();
    $query->close();
    return $row ?: null;
}

function getStudentByCode(mysqli $db, string $code): ?object {
    $query = $db->prepare("SELECT * FROM tbl_students WHERE student_id = ?");
    $query->bind_param('s', $code);
    $query->execute();
    $row = $query->get_result()->fetch_object();
    $query->close();
    return $row ?: null;
}

function registerStudent(mysqli $db, array $d): array {
    if ($d['password'] !== $d['confirm_password'])
        return ['ok' => false, 'msg' => 'Passwords do not match.'];
    if (strlen($d['password']) < 6)
        return ['ok' => false, 'msg' => 'Password must be at least 6 characters.'];

    $email = $d['email'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return ['ok' => false, 'msg' => 'Invalid email.'];
    
    $query = $db->prepare("SELECT id FROM tbl_students WHERE email = ?");
    $query->bind_param('s', $d['email']);
    $query->execute();
    if ($query->get_result()->num_rows > 0) {
        $query->close();
        return ['ok' => false, 'msg' => 'Email already registered.'];
    }
    $query->close();

    $mobile = $d['mobile'] ?? '';
    if ($mobile) {
        $query = $db->prepare("SELECT id FROM tbl_students WHERE mobile=?");
        $query->bind_param('s', $mobile);
        $query->execute();
        if ($query->get_result()->num_rows > 0) { $query->close(); return ['ok'=>false,'msg'=>'Mobile already registered.']; }
        $query->close();
    }

    $code   = 'STU' . strtoupper(substr(md5(microtime(true) . rand()), 0, 6));
    $mobile = $d['mobile'] ?? '';
    $query   = $db->prepare(
        "INSERT INTO tbl_students (student_id, full_name, email, password, mobile) VALUES (?, ?, ?, MD5(?), ?)"
    );
    $query->bind_param('sssss', $code, $d['full_name'], $d['email'], $d['password'], $mobile);
    $query->execute();
    $query->close();
    return ['ok' => true, 'msg' => "Registered! Your Student ID is <strong>$code</strong>."];
}

function updateStudent(mysqli $db, int $id, array $d): array {
    $mobile = $d['mobile'] ?? '';

    if ($mobile) {
        $query = $db->prepare("SELECT id FROM tbl_students WHERE mobile=?");
        $query->bind_param('s', $mobile);
        $query->execute();
        if ($query->get_result()->num_rows > 0) { $query->close(); return ['ok'=>false,'msg'=>'Mobile phone already had by other Student.Try Again!']; }
        $query->close();
    }

    $query   = $db->prepare("UPDATE tbl_students SET full_name=?, mobile=? WHERE id=?");
    $query->bind_param('ssi', $d['full_name'], $mobile, $id);
    $query->execute();
    $query->close();
    return ['ok' => true, 'msg' => 'Profile updated success.'];
}

function changeStudentPassword(mysqli $db, int $id, array $d): array {
    $query = $db->prepare("SELECT password FROM tbl_students WHERE id = ?");
    $query->bind_param('i', $id);
    $query->execute();
    $row = $query->get_result()->fetch_object();
    $query->close();

    if (!$row || $row->password !== md5($d['old_password']))
        return ['ok' => false, 'msg' => 'Current password is incorrect.'];
    if ($d['new_password'] !== $d['confirm_password'])
        return ['ok' => false, 'msg' => 'New passwords do not match.'];
    if (strlen($d['new_password']) < 6)
        return ['ok' => false, 'msg' => 'Password must be at least 6 characters.'];

    $query = $db->prepare("UPDATE tbl_students SET password = MD5(?) WHERE id = ?");
    $query->bind_param('si', $d['new_password'], $id);
    $query->execute();
    $query->close();
    return ['ok' => true, 'msg' => 'Password changed successfully.'];
}

function setStudentStatus(mysqli $db, int $id, int $status): void {
    $query = $db->prepare("UPDATE tbl_students SET status = ? WHERE id = ?");
    $query->bind_param('ii', $status, $id);
    $query->execute();
    $query->close();
}

function deleteStudent(mysqli $db, int $id): array {
    $s = getStudentById($db, $id);
    if (!$s) return ['ok' => false, 'msg' => 'Student not found.'];

    $query = $db->prepare("SELECT id FROM tbl_issues WHERE student_id = ? AND status = 'issued'");
    $query->bind_param('i', $id);
    $query->execute();
    if ($query->get_result()->num_rows > 0) {
        $query->close();
        return ['ok' => false, 'msg' => 'Cannot delete — student has books currently issued.'];
    }
    $query->close();

    $query = $db->prepare("DELETE FROM tbl_students WHERE id = ?");
    $query->bind_param('i', $id);
    $query->execute();
    $query->close();
    return ['ok' => true, 'msg' => 'Student deleted.'];
}

function studentStats(mysqli $db): object {
    $total   = $db->query("SELECT COUNT(*) AS n FROM tbl_students")->fetch_object()->n;
    $active  = $db->query("SELECT COUNT(*) AS n FROM tbl_students WHERE status=1")->fetch_object()->n;
    $blocked = $db->query("SELECT COUNT(*) AS n FROM tbl_students WHERE status=0")->fetch_object()->n;
    return (object)compact('total', 'active', 'blocked');
}

function loggedInStudent()
{
    global $db;
    if (!isset($_SESSION['student_id'])) return null;
    return getStudentById($db, (int)$_SESSION['student_id']);
}

function uploadImage($image)
{
    $dir = './assets/images/';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    if ($image['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload failed!');
    }

    $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (!in_array($ext, $allowed)) {
        throw new Exception('Invalid file type!');
    }

    $mime = mime_content_type($image['tmp_name']);
    $allowedMime = ['image/jpeg', 'image/png'];

    if (!in_array($mime, $allowedMime)) {
        throw new Exception('Invalid image file!');
    }

    // Validate size (500KB)
    if ($image['size'] > 500000) {
        throw new Exception('Image too large! Max 500KB');
    }

    // Generate new name
    $newName = uniqid('Img-') . '.' . $ext;
    $path = $dir . $newName;

    // Move file
    if (!move_uploaded_file($image['tmp_name'], $path)) {
        throw new Exception('Failed to save image!');
    }

    return $path;
}
function changeProfile($image)
{
    global $db;

    $user = loggedInStudent();
    if (!$user) return false;

    // Upload image
    $imgPath = uploadImage($image);
    if (!$imgPath) return false;

    $oldPath = __DIR__ . '/../' . $user->photo;

    if (!empty($user->photo) && file_exists($oldPath)) {
        unlink($oldPath);
    }

    // Update DB
    $query = $db->prepare("UPDATE tbl_students SET photo=? WHERE id=?");
    if (!$query) return false;

    $query->bind_param('si', $imgPath, $user->id);
    $result = $query->execute();
    $query->close();

    return $result;
}

function deleteProfileImg()
{
    global $db;
    $user = loggedInStudent();
    if ($user->photo && file_exists($user->photo)) unlink($user->photo);
    $query = $db->prepare("UPDATE tbl_students SET photo=NULL WHERE id=?");
    $query->bind_param('i', $user->id);
    $query->execute();
    $query->close();
    return true;
}