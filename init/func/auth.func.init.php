<?php

function adminLogin(mysqli $db, string $username, string $password): bool {
    $query = $db->prepare("SELECT id, username FROM tbl_admin WHERE username = ? AND password = MD5(?)");
    $query->bind_param('ss', $username, $password);
    $query->execute();
    $result = $query->get_result();
    $row    = $result->fetch_object();
    $query->close();

    if ($row) {
        $_SESSION['admin_id']   = $row->id;
        $_SESSION['admin_user'] = $row->username;
        return true;
    }
    return false;
}

function studentLogin(mysqli $db, string $email, string $password): string {

    $query = $db->prepare("SELECT * FROM tbl_students WHERE email = ? AND password = MD5(?)");
    $query->bind_param('ss', $email, $password);
    $query->execute();
    $s = $query->get_result()->fetch_object();
    $query->close();

    if (!$s)         return 'invalid';
    if (!$s->status) return 'blocked';

    $_SESSION['student_id']   = $s->id;           
    $_SESSION['student_sid']  = $s->student_id;  
    $_SESSION['student_name'] = $s->full_name;
    return 'ok';
}
function adminExists(mysqli $db, string $username): bool {
    $stmt = $db->prepare("SELECT id FROM tbl_admin WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_object();
    $stmt->close();
    return (bool) $row;
}

function studentExists(mysqli $db, string $email): bool {
    $stmt = $db->prepare("SELECT id FROM tbl_students WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_object();
    $stmt->close();
    return (bool) $row;
}

function logout(): void {
    session_unset();
    session_destroy();
}
