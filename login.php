<?php
// login.php - Handles login for all roles
require_once 'includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit();
}

$username = sanitize($conn, $_POST['username'] ?? '');
$password = sanitize($conn, $_POST['password'] ?? '');
$role     = sanitize($conn, $_POST['role'] ?? '');

if (!$username || !$password || !$role) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
    exit();
}

$md5pass = md5($password);

if ($role === 'admin') {
    $result = $conn->query("SELECT * FROM admins WHERE username='$username' AND password='$md5pass'");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role']      = 'admin';
        echo json_encode(['status' => 'success', 'redirect' => 'admin/dashboard.php', 'name' => $user['name']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid admin credentials']);
    }

} elseif ($role === 'teacher') {
    $result = $conn->query("SELECT * FROM teachers WHERE username='$username' AND password='$md5pass'");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role']      = 'teacher';
        echo json_encode(['status' => 'success', 'redirect' => 'teacher/dashboard.php', 'name' => $user['name']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid teacher credentials']);
    }

} elseif ($role === 'student') {
    $result = $conn->query("SELECT * FROM students WHERE username='$username' AND password='$md5pass'");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role']      = 'student';
        echo json_encode(['status' => 'success', 'redirect' => 'student/dashboard.php', 'name' => $user['name']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid student credentials']);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid role']);
}

$conn->close();
?>
