<?php
// Session SABSE PEHLE
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// =============================================
// includes/config.php - Auto-Setup Config
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // Agar MySQL password hai to yahan likhein
define('DB_NAME', 'student_management');

// Pehle bina database ke connect karo (for auto-create)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    $err = $conn->connect_error;
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || !empty($_POST['action'])) {
        header('Content-Type: application/json');
        die(json_encode(['status' => 'error', 'message' => 'MySQL se connect nahi ho pa raha. Error: ' . $err]));
    }
    die('<h2 style="font-family:sans-serif;color:red;padding:30px">MySQL Error: ' . htmlspecialchars($err) . '<br><br><small>XAMPP/WAMP mein MySQL start karo aur phir refresh karo.</small></h2>');
}

// Database auto-create
$conn->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8 COLLATE utf8_unicode_ci");
$conn->select_db(DB_NAME);

// Tables auto-create
$conn->query("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    subject VARCHAR(100),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    section VARCHAR(10),
    teacher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    roll_number VARCHAR(20),
    class_id INT,
    phone VARCHAR(20),
    address TEXT,
    date_of_birth DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20),
    class_id INT,
    teacher_id INT,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    exam_type ENUM('Unit Test', 'Mid Term', 'Final') DEFAULT 'Unit Test',
    marks_obtained DECIMAL(5,2),
    total_marks DECIMAL(5,2) DEFAULT 100,
    remarks TEXT,
    entered_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (entered_by) REFERENCES teachers(id) ON DELETE SET NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present', 'Absent', 'Late') DEFAULT 'Present',
    marked_by INT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (marked_by) REFERENCES teachers(id) ON DELETE SET NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    posted_by_admin INT,
    posted_by_teacher INT,
    target ENUM('All', 'Students', 'Teachers') DEFAULT 'All',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by_admin) REFERENCES admins(id) ON DELETE SET NULL,
    FOREIGN KEY (posted_by_teacher) REFERENCES teachers(id) ON DELETE SET NULL
)");

// Seed data - sirf jab DB bilkul nayi ho
$check = $conn->query("SELECT COUNT(*) as c FROM admins")->fetch_assoc();
if ((int)$check['c'] === 0) {
    $conn->query("INSERT INTO admins (name, username, password, email) VALUES ('Admin User', 'admin', MD5('admin123'), 'admin@school.com')");
    $conn->query("INSERT INTO teachers (name, username, password, email, subject, phone) VALUES
        ('John Smith',    'john',    MD5('tjohn123'),    'john@school.com',    'Mathematics', '9876543210'),
        ('Sarah Williams','sarah',   MD5('tsarah123'),   'sarah@school.com',   'Science',     '9876543211'),
        ('Michael Brown', 'michael', MD5('tmichael123'), 'michael@school.com', 'English',     '9876543212')");
    $conn->query("INSERT INTO classes (class_name, section, teacher_id) VALUES ('Class 10','A',1),('Class 10','B',2),('Class 11','A',3)");
    $conn->query("INSERT INTO students (name, username, password, email, roll_number, class_id, phone) VALUES
        ('Alice Johnson','alice',   MD5('alice123'),   'alice@student.com',   'R001',1,'9111111111'),
        ('Bob Martinez', 'bob',     MD5('bob123'),     'bob@student.com',     'R002',1,'9111111112'),
        ('Charlie Davis','charlie', MD5('charlie123'), 'charlie@student.com', 'R003',2,'9111111113'),
        ('Diana Lee',    'diana',   MD5('diana123'),   'diana@student.com',   'R004',2,'9111111114'),
        ('Evan Wilson',  'evan',    MD5('evan123'),    'evan@student.com',    'R005',3,'9111111115')");
    $conn->query("INSERT INTO subjects (subject_name, subject_code, class_id, teacher_id) VALUES
        ('Mathematics','MATH10',1,1),('Science','SCI10',1,2),('English','ENG10',1,3),
        ('Mathematics','MATH10B',2,1),('Physics','PHY11',3,2)");
    $conn->query("INSERT INTO marks (student_id, subject_id, exam_type, marks_obtained, total_marks, entered_by) VALUES
        (1,1,'Mid Term',85,100,1),(1,2,'Mid Term',78,100,2),(1,3,'Mid Term',92,100,3),
        (2,1,'Mid Term',70,100,1),(2,2,'Mid Term',88,100,2),
        (3,4,'Mid Term',65,100,1),(4,4,'Mid Term',91,100,1)");
    $conn->query("INSERT INTO announcements (title, content, posted_by_admin, target) VALUES
        ('School Annual Day','Annual day celebration on 15th April. All students must participate.',1,'All'),
        ('Exam Schedule Released','Final exam schedule has been posted on the notice board.',1,'Students')");
}

$conn->set_charset("utf8");

function isLoggedIn($role) {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($conn, $input) {
    return $conn->real_escape_string(trim($input));
}
?>
