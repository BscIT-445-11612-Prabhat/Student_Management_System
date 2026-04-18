<?php
require_once '../includes/config.php';
if (!isLoggedIn('student')) { echo json_encode(['status'=>'error','message'=>'Unauthorized']); exit(); }

header('Content-Type: application/json');
$action     = sanitize($conn, $_POST['action'] ?? '');
$student_id = (int)$_SESSION['user_id'];
$student    = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();
$class_id   = (int)($student['class_id'] ?? 0);

switch ($action) {
    case 'get_marks':
        $r = $conn->query("SELECT m.*, sub.subject_name FROM marks m JOIN subjects sub ON m.subject_id=sub.id WHERE m.student_id=$student_id ORDER BY m.created_at DESC");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_attendance':
        $r = $conn->query("SELECT * FROM attendance WHERE student_id=$student_id ORDER BY date DESC");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_subjects':
        $r = $conn->query("SELECT sub.*, t.name as teacher_name FROM subjects sub LEFT JOIN teachers t ON sub.teacher_id=t.id WHERE sub.class_id=$class_id ORDER BY sub.subject_name");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_announcements':
        $r = $conn->query("SELECT * FROM announcements WHERE target IN ('All','Students') ORDER BY created_at DESC");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    default:
        echo json_encode(['status'=>'error','message'=>'Unknown action']);
}
$conn->close();
?>
