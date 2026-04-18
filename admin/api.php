<?php
// admin/api.php - Admin API Handler
require_once '../includes/config.php';
if (!isLoggedIn('admin')) { echo json_encode(['status' => 'error', 'message' => 'Unauthorized']); exit(); }

header('Content-Type: application/json');
$action = sanitize($conn, $_POST['action'] ?? '');

switch ($action) {
    case 'get_students':
        $r = $conn->query("SELECT s.*, c.class_name, c.section FROM students s LEFT JOIN classes c ON s.class_id=c.id ORDER BY s.name");
        echo json_encode(['status'=>'success', 'data'=> $r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'add_student':
        $name     = sanitize($conn, $_POST['name'] ?? '');
        $username = sanitize($conn, $_POST['username'] ?? '');
        $password = md5(sanitize($conn, $_POST['password'] ?? ''));
        $email    = sanitize($conn, $_POST['email'] ?? '');
        $roll     = sanitize($conn, $_POST['roll_number'] ?? '');
        $class_id = (int)($_POST['class_id'] ?? 0);
        $phone    = sanitize($conn, $_POST['phone'] ?? '');
        $dob      = sanitize($conn, $_POST['dob'] ?? '');
        $address  = sanitize($conn, $_POST['address'] ?? '');
        if (!$name || !$username) { echo json_encode(['status'=>'error','message'=>'Name and username required']); break; }
        $dob_val = $dob ? "'$dob'" : 'NULL';
        $class_val = $class_id ? $class_id : 'NULL';
        $r = $conn->query("INSERT INTO students (name,username,password,email,roll_number,class_id,phone,address,date_of_birth) VALUES ('$name','$username','$password','$email','$roll',$class_val,'$phone','$address',$dob_val)");
        echo json_encode($r ? ['status'=>'success'] : ['status'=>'error','message'=>$conn->error]);
        break;

    case 'get_teachers':
        $r = $conn->query("SELECT * FROM teachers ORDER BY name");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'add_teacher':
        $name     = sanitize($conn, $_POST['name'] ?? '');
        $username = sanitize($conn, $_POST['username'] ?? '');
        $password = md5(sanitize($conn, $_POST['password'] ?? ''));
        $email    = sanitize($conn, $_POST['email'] ?? '');
        $subject  = sanitize($conn, $_POST['subject'] ?? '');
        $phone    = sanitize($conn, $_POST['phone'] ?? '');
        if (!$name || !$username) { echo json_encode(['status'=>'error','message'=>'Name and username required']); break; }
        $r = $conn->query("INSERT INTO teachers (name,username,password,email,subject,phone) VALUES ('$name','$username','$password','$email','$subject','$phone')");
        echo json_encode($r ? ['status'=>'success','teacher_id'=>$conn->insert_id] : ['status'=>'error','message'=>$conn->error]);
        break;

    case 'get_classes':
        $r = $conn->query("SELECT c.*, t.name as teacher_name FROM classes c LEFT JOIN teachers t ON c.teacher_id=t.id ORDER BY c.class_name, c.section");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'add_class':
        $class_name = sanitize($conn, $_POST['class_name'] ?? '');
        $section    = sanitize($conn, $_POST['section'] ?? '');
        $teacher_id = (int)($_POST['teacher_id'] ?? 0);
        $t_val = $teacher_id ? $teacher_id : 'NULL';
        $r = $conn->query("INSERT INTO classes (class_name,section,teacher_id) VALUES ('$class_name','$section',$t_val)");
        echo json_encode($r ? ['status'=>'success'] : ['status'=>'error','message'=>$conn->error]);
        break;

    case 'get_subjects':
        $r = $conn->query("SELECT sub.*, c.class_name, c.section, t.name as teacher_name FROM subjects sub LEFT JOIN classes c ON sub.class_id=c.id LEFT JOIN teachers t ON sub.teacher_id=t.id ORDER BY sub.subject_name");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'add_subject':
        $sname    = sanitize($conn, $_POST['subject_name'] ?? '');
        $scode    = sanitize($conn, $_POST['subject_code'] ?? '');
        $class_id = (int)($_POST['class_id'] ?? 0);
        $teach_id = (int)($_POST['teacher_id'] ?? 0);
        $c_val = $class_id ? $class_id : 'NULL';
        $t_val = $teach_id ? $teach_id : 'NULL';
        $r = $conn->query("INSERT INTO subjects (subject_name,subject_code,class_id,teacher_id) VALUES ('$sname','$scode',$c_val,$t_val)");
        echo json_encode($r ? ['status'=>'success'] : ['status'=>'error','message'=>$conn->error]);
        break;

    case 'get_all_marks':
        $r = $conn->query("SELECT m.*, s.name as student_name, sub.subject_name FROM marks m JOIN students s ON m.student_id=s.id JOIN subjects sub ON m.subject_id=sub.id ORDER BY m.created_at DESC");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_all_attendance':
        $r = $conn->query("SELECT a.*, s.name as student_name, c.class_name, c.section FROM attendance a JOIN students s ON a.student_id=s.id JOIN classes c ON a.class_id=c.id ORDER BY a.date DESC");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'get_announcements':
        $r = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
        echo json_encode(['status'=>'success','data'=>$r->fetch_all(MYSQLI_ASSOC)]);
        break;

    case 'add_announcement':
        $title   = sanitize($conn, $_POST['title'] ?? '');
        $content = sanitize($conn, $_POST['content'] ?? '');
        $target  = sanitize($conn, $_POST['target'] ?? 'All');
        $admin_id = (int)$_SESSION['user_id'];
        $r = $conn->query("INSERT INTO announcements (title,content,posted_by_admin,target) VALUES ('$title','$content',$admin_id,'$target')");
        echo json_encode($r ? ['status'=>'success'] : ['status'=>'error','message'=>$conn->error]);
        break;

    case 'delete_record':
        $type = sanitize($conn, $_POST['type'] ?? '');
        $id   = (int)($_POST['id'] ?? 0);
        $tables = ['student'=>'students','teacher'=>'teachers','class'=>'classes','subject'=>'subjects','announcement'=>'announcements','mark'=>'marks'];
        if (!isset($tables[$type]) || !$id) { echo json_encode(['status'=>'error','message'=>'Invalid']); break; }
        $table = $tables[$type];
        $r = $conn->query("DELETE FROM $table WHERE id=$id");
        echo json_encode($r ? ['status'=>'success'] : ['status'=>'error','message'=>$conn->error]);
        break;

    default:
        echo json_encode(['status'=>'error','message'=>'Unknown action']);
}
$conn->close();
?>
