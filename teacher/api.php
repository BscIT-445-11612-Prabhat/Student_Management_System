<?php
require_once '../includes/config.php';
if (!isLoggedIn('teacher')) { echo json_encode(['status'=>'error','message'=>'Unauthorized']); exit(); }

header('Content-Type: application/json');
$action     = sanitize($conn, $_POST['action'] ?? '');
$teacher_id = (int)$_SESSION['user_id'];

switch ($action) {
    case 'get_my_subjects':
        $r = $conn->query("SELECT sub.*, c.class_name, c.section FROM subjects sub LEFT JOIN classes c ON sub.class_id=c.id WHERE sub.teacher_id=$teacher_id");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_my_students':
        $r = $conn->query("SELECT DISTINCT s.*, c.class_name, c.section FROM students s JOIN classes c ON s.class_id=c.id WHERE c.id IN (SELECT DISTINCT class_id FROM subjects WHERE teacher_id=$teacher_id) ORDER BY s.name");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_my_classes':
        $r = $conn->query("SELECT DISTINCT c.* FROM classes c JOIN subjects sub ON c.id=sub.class_id WHERE sub.teacher_id=$teacher_id");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_students_by_class':
        $class_id = (int)($_POST['class_id'] ?? 0);
        $r = $conn->query("SELECT * FROM students WHERE class_id=$class_id ORDER BY name");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_my_marks':
        $r = $conn->query("SELECT m.*, s.name as student_name, sub.subject_name FROM marks m JOIN students s ON m.student_id=s.id JOIN subjects sub ON m.subject_id=sub.id WHERE m.entered_by=$teacher_id ORDER BY m.created_at DESC LIMIT 10");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'add_marks':
        $student_id  = (int)($_POST['student_id'] ?? 0);
        $subject_id  = (int)($_POST['subject_id'] ?? 0);
        $exam_type   = sanitize($conn, $_POST['exam_type'] ?? 'Unit Test');
        $marks_obt   = (float)($_POST['marks_obtained'] ?? 0);
        $total       = (float)($_POST['total_marks'] ?? 100);
        $remarks     = sanitize($conn, $_POST['remarks'] ?? '');
        if (!$student_id || !$subject_id) { echo json_encode(['status'=>'error','message'=>'Student and subject required']); break; }
        $r = $conn->query("INSERT INTO marks (student_id,subject_id,exam_type,marks_obtained,total_marks,remarks,entered_by) VALUES ($student_id,$subject_id,'$exam_type',$marks_obt,$total,'$remarks',$teacher_id)");
        echo json_encode($r ? ['status'=>'success'] : ['status'=>'error','message'=>$conn->error]);
        break;

    case 'save_attendance':
        $class_id = (int)($_POST['class_id'] ?? 0);
        $date     = sanitize($conn, $_POST['date'] ?? date('Y-m-d'));
        $records  = json_decode($_POST['records'] ?? '[]', true);
        if (!$class_id || !$records) { echo json_encode(['status'=>'error','message'=>'Invalid data']); break; }
        // Delete existing for this class/date
        $conn->query("DELETE FROM attendance WHERE class_id=$class_id AND date='$date'");
        $ok = true;
        foreach ($records as $rec) {
            $sid    = (int)$rec['student_id'];
            $status = sanitize($conn, $rec['status']);
            if (!$conn->query("INSERT INTO attendance (student_id,class_id,date,status,marked_by) VALUES ($sid,$class_id,'$date','$status',$teacher_id)")) $ok = false;
        }
        echo json_encode($ok ? ['status'=>'success'] : ['status'=>'error','message'=>'Partial failure']);
        break;

    case 'get_announcements':
        $r = $conn->query("SELECT * FROM announcements WHERE target IN ('All','Teachers') ORDER BY created_at DESC");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    default:
        echo json_encode(['status'=>'error','message'=>'Unknown action']);
}
$conn->close();
?>
