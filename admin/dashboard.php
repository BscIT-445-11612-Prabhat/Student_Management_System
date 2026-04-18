<?php
require_once '../includes/config.php';
if (!isLoggedIn('admin')) redirect('../index.php');

// Fetch counts
$total_students = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$total_teachers = $conn->query("SELECT COUNT(*) as c FROM teachers")->fetch_assoc()['c'];
$total_classes  = $conn->query("SELECT COUNT(*) as c FROM classes")->fetch_assoc()['c'];
$announcements  = $conn->query("SELECT COUNT(*) as c FROM announcements")->fetch_assoc()['c'];

// Recent students
$recent_students = $conn->query("SELECT s.*, c.class_name, c.section FROM students s LEFT JOIN classes c ON s.class_id=c.id ORDER BY s.created_at DESC LIMIT 5");

// Recent marks
$recent_marks = $conn->query("SELECT m.*, s.name as sname, sub.subject_name FROM marks m JOIN students s ON m.student_id=s.id JOIN subjects sub ON m.subject_id=sub.id ORDER BY m.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard — Student Management System</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">🎓</div>
        <h2>Student Management System</h2>
        <span class="role-badge badge-admin">Admin Panel</span>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar avatar-admin"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
        <div class="user-info">
            <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <small>Super Administrator</small>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-title">Main</div>
        <a class="nav-item active" onclick="showSection('dashboard')"><i class="fas fa-th-large"></i> Dashboard</a>
        <div class="nav-section-title">Management</div>
        <a class="nav-item" onclick="showSection('students')"><i class="fas fa-user-graduate"></i> Students</a>
        <a class="nav-item" onclick="showSection('teachers')"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
        <a class="nav-item" onclick="showSection('classes')"><i class="fas fa-school"></i> Classes</a>
        <a class="nav-item" onclick="showSection('subjects')"><i class="fas fa-book"></i> Subjects</a>
        <div class="nav-section-title">Academic</div>
        <a class="nav-item" onclick="showSection('marks')"><i class="fas fa-star"></i> All Marks</a>
        <a class="nav-item" onclick="showSection('attendance')"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a class="nav-item" onclick="showSection('announcements')"><i class="fas fa-bullhorn"></i> Announcements</a>
        <div class="nav-section-title">Reports</div>
        <a class="nav-item" onclick="showSection('reports')"><i class="fas fa-file-alt"></i> Generate Reports</a>
    </nav>
    <div class="sidebar-footer">
        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    </div>
</aside>

<!-- MAIN -->
<div class="main-content">
    <div class="topbar">
        <div>
            <h1 id="page-title">Dashboard Overview</h1>
            <p id="page-sub">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?></p>
        </div>
        <div class="topbar-right">
            <div class="topbar-date" id="clock"></div>
            <button class="btn btn-primary btn-sm" onclick="showSection('students'); openModal('addStudentModal')">
                <i class="fas fa-plus"></i> Add Student
            </button>
        </div>
    </div>

    <div class="page-body">

        <!-- DASHBOARD SECTION -->
        <div class="section active" id="sec-dashboard">
            <div class="stats-grid">
                <div class="stat-card gold">
                    <div class="stat-icon icon-gold"><i class="fas fa-user-graduate"></i></div>
                    <div class="stat-value"><?= $total_students ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon icon-green"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="stat-value"><?= $total_teachers ?></div>
                    <div class="stat-label">Teachers</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon icon-blue"><i class="fas fa-school"></i></div>
                    <div class="stat-value"><?= $total_classes ?></div>
                    <div class="stat-label">Classes</div>
                </div>
                <div class="stat-card red">
                    <div class="stat-icon icon-purple"><i class="fas fa-bullhorn"></i></div>
                    <div class="stat-value"><?= $announcements ?></div>
                    <div class="stat-label">Announcements</div>
                </div>
            </div>

            <div class="grid-2">
                <div class="card">
                    <div class="card-header"><h3><i class="fas fa-users text-gold"></i> Recent Students</h3></div>
                    <div class="card-body" style="padding:0">
                        <div class="table-responsive">
                        <table>
                            <thead><tr><th>Name</th><th>Roll</th><th>Class</th></tr></thead>
                            <tbody>
                            <?php while($s = $recent_students->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                                <td><?= $s['roll_number'] ?></td>
                                <td><?= $s['class_name'] ? $s['class_name'].' '.$s['section'] : '—' ?></td>
                            </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><h3><i class="fas fa-star text-gold"></i> Recent Marks</h3></div>
                    <div class="card-body" style="padding:0">
                        <div class="table-responsive">
                        <table>
                            <thead><tr><th>Student</th><th>Subject</th><th>Score</th></tr></thead>
                            <tbody>
                            <?php while($m = $recent_marks->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($m['sname']) ?></td>
                                <td><?= htmlspecialchars($m['subject_name']) ?></td>
                                <td><strong class="text-gold"><?= $m['marks_obtained'] ?>/<?= $m['total_marks'] ?></strong></td>
                            </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STUDENTS SECTION -->
        <div class="section" id="sec-students">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-user-graduate"></i> All Students</h3>
                    <button class="btn btn-primary btn-sm" onclick="openModal('addStudentModal')"><i class="fas fa-plus"></i> Add Student</button>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <table id="students-table">
                        <thead><tr><th>#</th><th>Name</th><th>Username</th><th>Roll</th><th>Class</th><th>Phone</th><th>Actions</th></tr></thead>
                        <tbody id="students-body"><tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- TEACHERS SECTION -->
        <div class="section" id="sec-teachers">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-chalkboard-teacher"></i> All Teachers</h3>
                    <button class="btn btn-primary btn-sm" onclick="openModal('addTeacherModal')"><i class="fas fa-plus"></i> Add Teacher</button>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <table>
                        <thead><tr><th>#</th><th>Name</th><th>Username</th><th>Subject</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
                        <tbody id="teachers-body"><tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- CLASSES SECTION -->
        <div class="section" id="sec-classes">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-school"></i> Classes</h3>
                    <button class="btn btn-primary btn-sm" onclick="openModal('addClassModal')"><i class="fas fa-plus"></i> Add Class</button>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <table>
                        <thead><tr><th>#</th><th>Class</th><th>Section</th><th>Class Teacher</th><th>Actions</th></tr></thead>
                        <tbody id="classes-body"><tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- SUBJECTS SECTION -->
        <div class="section" id="sec-subjects">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-book"></i> Subjects</h3>
                    <button class="btn btn-primary btn-sm" onclick="openModal('addSubjectModal')"><i class="fas fa-plus"></i> Add Subject</button>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <table>
                        <thead><tr><th>#</th><th>Subject</th><th>Code</th><th>Class</th><th>Teacher</th><th>Actions</th></tr></thead>
                        <tbody id="subjects-body"><tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- MARKS SECTION -->
        <div class="section" id="sec-marks">
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-star"></i> All Marks</h3></div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <table>
                        <thead><tr><th>#</th><th>Student</th><th>Subject</th><th>Exam</th><th>Marks</th><th>Percentage</th></tr></thead>
                        <tbody id="marks-body"><tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ATTENDANCE SECTION -->
        <div class="section" id="sec-attendance">
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-calendar-check"></i> Attendance Records</h3></div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <table>
                        <thead><tr><th>#</th><th>Student</th><th>Class</th><th>Date</th><th>Status</th></tr></thead>
                        <tbody id="attendance-body"><tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ANNOUNCEMENTS SECTION -->
        <div class="section" id="sec-announcements">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-bullhorn"></i> Announcements</h3>
                    <button class="btn btn-primary btn-sm" onclick="openModal('addAnnouncementModal')"><i class="fas fa-plus"></i> New</button>
                </div>
                <div class="card-body" id="announcements-body" style="min-height:100px">Loading...</div>
            </div>
        </div>

        <!-- REPORTS SECTION -->
        <div class="section" id="sec-reports">
            <div class="card" style="margin-bottom:20px">
                <div class="card-header">
                    <h3><i class="fas fa-filter"></i> Report Filters</h3>
                </div>
                <div class="card-body">
                    <div class="form-row" style="display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end">
                        <div class="form-group" style="flex:1;min-width:180px">
                            <label>Report Type</label>
                            <select id="rpt-type" class="form-control" onchange="updateReportFilters()">
                                <option value="students">Students Report</option>
                                <option value="marks">Marks / Result Report</option>
                                <option value="attendance">Attendance Report</option>
                                <option value="teachers">Teachers Report</option>
                                <option value="announcements">Announcements Report</option>
                            </select>
                        </div>
                        <div class="form-group rpt-class-filter" style="flex:1;min-width:180px">
                            <label>Class</label>
                            <select id="rpt-class" class="form-control">
                                <option value="">All Classes</option>
                            </select>
                        </div>
                        <div class="form-group rpt-subject-filter" style="flex:1;min-width:180px">
                            <label>Subject</label>
                            <select id="rpt-subject" class="form-control">
                                <option value="">All Subjects</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex:1;min-width:140px">
                            <label>From Date</label>
                            <input type="date" id="rpt-from" class="form-control">
                        </div>
                        <div class="form-group" style="flex:1;min-width:140px">
                            <label>To Date</label>
                            <input type="date" id="rpt-to" class="form-control">
                        </div>
                        <div class="form-group" style="min-width:140px">
                            <button class="btn btn-primary" onclick="generateReport()"><i class="fas fa-search"></i> Generate</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Report Output -->
            <div class="card" id="rpt-output-card" style="display:none">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
                    <h3 id="rpt-output-title"><i class="fas fa-file-alt"></i> Report</h3>
                    <div style="display:flex;gap:10px">
                        <button class="btn btn-success btn-sm" onclick="printReport()"><i class="fas fa-print"></i> Print / Save PDF</button>
                    </div>
                </div>
                <div class="card-body" id="rpt-output-body">
                    <div id="rpt-loading" style="text-align:center;padding:40px;color:var(--text-muted)">
                        <i class="fas fa-spinner fa-spin fa-2x"></i><br><br>Generating report...
                    </div>
                    <div id="rpt-content" style="display:none"></div>
                </div>
            </div>
        </div>

    </div><!-- page-body -->
</div><!-- main-content -->

<!-- ===== MODALS ===== -->

<!-- Add Student -->
<div class="modal-overlay" id="addStudentModal">
<div class="modal">
    <div class="modal-header">
        <h3><i class="fas fa-user-graduate"></i> Add Student</h3>
        <button class="modal-close" onclick="closeModal('addStudentModal')">✕</button>
    </div>
    <div class="modal-body">
        <div class="alert alert-error" id="addStudentAlert"></div>
        <div class="form-row">
            <div class="form-group"><label>Full Name</label><input type="text" id="s_name" placeholder="Alice Johnson"></div>
            <div class="form-group"><label>Username</label><input type="text" id="s_username" placeholder="alice"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Password</label><input type="text" id="s_password" placeholder="alice123"></div>
            <div class="form-group"><label>Roll Number</label><input type="text" id="s_roll" placeholder="R001"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Email</label><input type="email" id="s_email" placeholder="student@school.com"></div>
            <div class="form-group"><label>Phone</label><input type="text" id="s_phone" placeholder="9876543210"></div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Class <span style="color:var(--red)">*</span></label>
                <select id="s_class" style="background:var(--navy2);border:1px solid var(--border);color:var(--text);width:100%;padding:13px 14px;border-radius:10px;font-family:inherit;font-size:14px">
                    <option value="">— Class Select Karo (Zaroori) —</option>
                </select>
            </div>
            <div class="form-group"><label>Date of Birth</label><input type="date" id="s_dob"></div>
        </div>
        <div class="form-group"><label>Address</label><textarea id="s_address" rows="2" placeholder="Student address..."></textarea></div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" onclick="closeModal('addStudentModal')">Cancel</button>
        <button class="btn btn-primary" onclick="addStudent()"><i class="fas fa-save"></i> Save Student</button>
    </div>
</div>
</div>

<!-- Add Teacher -->
<div class="modal-overlay" id="addTeacherModal">
<div class="modal">
    <div class="modal-header">
        <h3><i class="fas fa-chalkboard-teacher"></i> Add Teacher</h3>
        <button class="modal-close" onclick="closeModal('addTeacherModal')">✕</button>
    </div>
    <div class="modal-body">
        <div class="alert alert-error" id="addTeacherAlert"></div>
        <div class="form-row">
            <div class="form-group"><label>Full Name</label><input type="text" id="t_name" placeholder="John Smith"></div>
            <div class="form-group"><label>Username</label><input type="text" id="t_username" placeholder="john"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Password</label><input type="text" id="t_password" placeholder="tjohn123"></div>
            <div class="form-group"><label>Phone</label><input type="text" id="t_phone" placeholder="9876543210"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Email</label><input type="email" id="t_email" placeholder="teacher@school.com"></div>
        </div>
        <div style="border-top:1px solid var(--border);margin:16px 0;padding-top:16px">
            <p style="font-size:12px;color:var(--gold);font-weight:600;margin-bottom:12px;text-transform:uppercase;letter-spacing:0.05em"><i class="fas fa-book"></i> Subject & Class Assign Karo (Optional)</p>
            <div class="form-row">
                <div class="form-group"><label>Subject Name</label><input type="text" id="t_subject" placeholder="e.g. Mathematics"></div>
                <div class="form-group"><label>Subject Code</label><input type="text" id="t_subcode" placeholder="e.g. MATH10"></div>
            </div>
            <div class="form-group"><label>Class Assign Karo</label><select id="t_class"><option value="">— Class Select Karo —</option></select></div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" onclick="closeModal('addTeacherModal')">Cancel</button>
        <button class="btn btn-primary" onclick="addTeacher()"><i class="fas fa-save"></i> Save Teacher</button>
    </div>
</div>
</div>

<!-- Add Class -->
<div class="modal-overlay" id="addClassModal">
<div class="modal">
    <div class="modal-header">
        <h3><i class="fas fa-school"></i> Add Class</h3>
        <button class="modal-close" onclick="closeModal('addClassModal')">✕</button>
    </div>
    <div class="modal-body">
        <div class="alert alert-error" id="addClassAlert"></div>
        <div class="form-row">
            <div class="form-group"><label>Class Name</label><input type="text" id="cl_name" placeholder="Class 10"></div>
            <div class="form-group"><label>Section</label><input type="text" id="cl_section" placeholder="A"></div>
        </div>
        <div class="form-group"><label>Class Teacher</label><select id="cl_teacher"><option value="">— Select Teacher —</option></select></div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" onclick="closeModal('addClassModal')">Cancel</button>
        <button class="btn btn-primary" onclick="addClass()"><i class="fas fa-save"></i> Save Class</button>
    </div>
</div>
</div>

<!-- Add Subject -->
<div class="modal-overlay" id="addSubjectModal">
<div class="modal">
    <div class="modal-header">
        <h3><i class="fas fa-book"></i> Add Subject</h3>
        <button class="modal-close" onclick="closeModal('addSubjectModal')">✕</button>
    </div>
    <div class="modal-body">
        <div class="alert alert-error" id="addSubjectAlert"></div>
        <div class="form-row">
            <div class="form-group"><label>Subject Name</label><input type="text" id="sub_name" placeholder="Mathematics"></div>
            <div class="form-group"><label>Subject Code</label><input type="text" id="sub_code" placeholder="MATH10"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Class</label><select id="sub_class"><option value="">— Select Class —</option></select></div>
            <div class="form-group"><label>Teacher</label><select id="sub_teacher"><option value="">— Select Teacher —</option></select></div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" onclick="closeModal('addSubjectModal')">Cancel</button>
        <button class="btn btn-primary" onclick="addSubject()"><i class="fas fa-save"></i> Save Subject</button>
    </div>
</div>
</div>

<!-- Add Announcement -->
<div class="modal-overlay" id="addAnnouncementModal">
<div class="modal">
    <div class="modal-header">
        <h3><i class="fas fa-bullhorn"></i> New Announcement</h3>
        <button class="modal-close" onclick="closeModal('addAnnouncementModal')">✕</button>
    </div>
    <div class="modal-body">
        <div class="alert alert-error" id="addAnnouncementAlert"></div>
        <div class="form-group"><label>Title</label><input type="text" id="ann_title" placeholder="Announcement title"></div>
        <div class="form-group"><label>Target Audience</label>
            <select id="ann_target">
                <option value="All">All (Students + Teachers)</option>
                <option value="Students">Students Only</option>
                <option value="Teachers">Teachers Only</option>
            </select>
        </div>
        <div class="form-group"><label>Content</label><textarea id="ann_content" rows="4" placeholder="Write announcement content..."></textarea></div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-danger" onclick="closeModal('addAnnouncementModal')">Cancel</button>
        <button class="btn btn-primary" onclick="addAnnouncement()"><i class="fas fa-paper-plane"></i> Post</button>
    </div>
</div>
</div>

<script>
// Clock
function updateClock() {
    document.getElementById('clock').textContent = new Date().toLocaleString('en-IN', { weekday:'short', year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' });
}
updateClock(); setInterval(updateClock, 1000);

// Section nav
const titles = { dashboard: ['Dashboard Overview', 'Welcome back'], students: ['Students Management', 'View and manage all students'], teachers: ['Teachers Management', 'View and manage all teachers'], classes: ['Classes Management', 'View and manage all classes'], subjects: ['Subjects', 'Manage subjects'], marks: ['All Marks', 'View all student marks'], attendance: ['Attendance Records', 'View attendance data'], announcements: ['Announcements', 'Manage announcements'], reports: ['Generate Reports', 'Create and print student, marks & attendance reports'] };

function showSection(s) {
    document.querySelectorAll('.section').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    document.getElementById('sec-' + s).classList.add('active');
    event.currentTarget?.classList.add('active');
    document.getElementById('page-title').textContent = titles[s][0];
    document.getElementById('page-sub').textContent = titles[s][1];
    loaders[s]?.();
}

// Modal helpers
function openModal(id) { document.getElementById(id).classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }
document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) o.classList.remove('show'); }));

function showAlert(id, msg, type='error') {
    const el = document.getElementById(id);
    el.className = 'alert alert-' + type + ' show';
    el.textContent = msg;
    if (type === 'success') setTimeout(() => el.classList.remove('show'), 3000);
}

// API helper
async function api(action, data={}) {
    const fd = new FormData();
    fd.append('action', action);
    Object.entries(data).forEach(([k,v]) => fd.append(k, v));
    const res = await fetch('api.php', { method: 'POST', body: fd });
    return res.json();
}

// ===== LOADERS =====
const loaders = {
    students: loadStudents,
    teachers: loadTeachers,
    classes:  loadClasses,
    subjects: loadSubjects,
    marks:    loadMarks,
    attendance: loadAttendance,
    announcements: loadAnnouncements,
    reports: loadReportFilters,
};

async function loadStudents() {
    const r = await api('get_students');
    const tbody = document.getElementById('students-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="7" class="empty-state">No students found</td></tr>'; return; }
    tbody.innerHTML = r.data.map((s,i) => `
        <tr>
            <td>${i+1}</td>
            <td><strong>${s.name}</strong><br><small class="text-muted">${s.email||''}</small></td>
            <td><code style="background:rgba(255,255,255,0.06);padding:2px 6px;border-radius:4px;font-size:12px">${s.username}</code></td>
            <td>${s.roll_number||'—'}</td>
            <td>${s.class_name ? s.class_name+' '+s.section : '—'}</td>
            <td>${s.phone||'—'}</td>
            <td><button class="btn btn-danger btn-sm" onclick="deleteRecord('student',${s.id})"><i class="fas fa-trash"></i></button></td>
        </tr>`).join('');
}

async function loadTeachers() {
    const r = await api('get_teachers');
    const tbody = document.getElementById('teachers-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="7">No teachers found</td></tr>'; return; }
    tbody.innerHTML = r.data.map((t,i) => `
        <tr>
            <td>${i+1}</td>
            <td><strong>${t.name}</strong></td>
            <td><code style="background:rgba(255,255,255,0.06);padding:2px 6px;border-radius:4px;font-size:12px">${t.username}</code></td>
            <td>${t.subject||'—'}</td>
            <td>${t.email||'—'}</td>
            <td>${t.phone||'—'}</td>
            <td><button class="btn btn-danger btn-sm" onclick="deleteRecord('teacher',${t.id})"><i class="fas fa-trash"></i></button></td>
        </tr>`).join('');
}

async function loadClasses() {
    const r = await api('get_classes');
    const tbody = document.getElementById('classes-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="5">No classes found</td></tr>'; return; }
    tbody.innerHTML = r.data.map((c,i) => `
        <tr>
            <td>${i+1}</td>
            <td><strong>${c.class_name}</strong></td>
            <td>${c.section||'—'}</td>
            <td>${c.teacher_name||'—'}</td>
            <td><button class="btn btn-danger btn-sm" onclick="deleteRecord('class',${c.id})"><i class="fas fa-trash"></i></button></td>
        </tr>`).join('');
}

async function loadSubjects() {
    const r = await api('get_subjects');
    const tbody = document.getElementById('subjects-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="6">No subjects found</td></tr>'; return; }
    tbody.innerHTML = r.data.map((s,i) => `
        <tr>
            <td>${i+1}</td>
            <td><strong>${s.subject_name}</strong></td>
            <td>${s.subject_code||'—'}</td>
            <td>${s.class_name ? s.class_name+' '+s.section : '—'}</td>
            <td>${s.teacher_name||'—'}</td>
            <td><button class="btn btn-danger btn-sm" onclick="deleteRecord('subject',${s.id})"><i class="fas fa-trash"></i></button></td>
        </tr>`).join('');
}

async function loadMarks() {
    const r = await api('get_all_marks');
    const tbody = document.getElementById('marks-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="6">No marks found</td></tr>'; return; }
    tbody.innerHTML = r.data.map((m,i) => {
        const pct = Math.round((m.marks_obtained / m.total_marks) * 100);
        const col = pct >= 75 ? 'text-green' : pct >= 50 ? 'text-gold' : 'text-red';
        return `<tr>
            <td>${i+1}</td>
            <td>${m.student_name}</td>
            <td>${m.subject_name}</td>
            <td><span class="badge badge-info">${m.exam_type}</span></td>
            <td><strong>${m.marks_obtained}/${m.total_marks}</strong></td>
            <td><strong class="${col}">${pct}%</strong></td>
        </tr>`;
    }).join('');
}

async function loadAttendance() {
    const r = await api('get_all_attendance');
    const tbody = document.getElementById('attendance-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="5">No attendance records</td></tr>'; return; }
    tbody.innerHTML = r.data.map((a,i) => `
        <tr>
            <td>${i+1}</td>
            <td>${a.student_name}</td>
            <td>${a.class_name} ${a.section}</td>
            <td>${a.date}</td>
            <td><span class="badge badge-${a.status.toLowerCase()}">${a.status}</span></td>
        </tr>`).join('');
}

async function loadAnnouncements() {
    const r = await api('get_announcements');
    const box = document.getElementById('announcements-body');
    if (!r.data?.length) { box.innerHTML = '<div class="empty-state"><i class="fas fa-bullhorn"></i><p>No announcements yet</p></div>'; return; }
    box.innerHTML = r.data.map(a => `
        <div style="padding:16px;border:1px solid var(--border);border-radius:12px;margin-bottom:12px;background:var(--card-bg)">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                <strong style="color:var(--white)">${a.title}</strong>
                <div style="display:flex;gap:8px;align-items:center">
                    <span class="badge badge-info">${a.target}</span>
                    <button class="btn btn-danger btn-sm" onclick="deleteRecord('announcement',${a.id})"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            <p style="color:var(--text);font-size:13px">${a.content}</p>
            <small class="text-muted" style="margin-top:6px;display:block">${a.created_at}</small>
        </div>`).join('');
}

// ===== DROPDOWN HELPERS (har baar fresh load) =====
function fillSelect(selId, items, valKey, labelFn, defaultText) {
    const sel = document.getElementById(selId);
    if (!sel) return;
    sel.innerHTML = '<option value="">' + defaultText + '</option>';
    (items || []).forEach(item => sel.add(new Option(labelFn(item), item[valKey])));
}

async function refreshDropdowns() {
    const [cr, tr] = await Promise.all([api('get_classes'), api('get_teachers')]);
    const classes  = cr.data  || [];
    const teachers = tr.data  || [];

    // Class dropdowns
    ['s_class','sub_class','t_class'].forEach(id =>
        fillSelect(id, classes, 'id', c => c.class_name+' '+c.section, '— Class Select Karo —')
    );
    // Teacher dropdowns
    ['cl_teacher','sub_teacher'].forEach(id =>
        fillSelect(id, teachers, 'id', t => t.name, '— Teacher Select Karo —')
    );
}
refreshDropdowns();

// ===== CRUD Actions =====
async function addStudent() {
    const d = {
        name: document.getElementById('s_name').value,
        username: document.getElementById('s_username').value,
        password: document.getElementById('s_password').value,
        email: document.getElementById('s_email').value,
        roll_number: document.getElementById('s_roll').value,
        class_id: document.getElementById('s_class').value,
        phone: document.getElementById('s_phone').value,
        dob: document.getElementById('s_dob').value,
        address: document.getElementById('s_address').value
    };
    if (!d.name || !d.username || !d.password) { showAlert('addStudentAlert','Naam, username aur password zaroori hain'); return; }
    const r = await api('add_student', d);
    if (r.status === 'success') {
        closeModal('addStudentModal');
        ['s_name','s_username','s_password','s_roll','s_email','s_phone','s_address'].forEach(id => document.getElementById(id).value='');
        document.getElementById('s_class').value='';
        loadStudents();
    } else showAlert('addStudentAlert', r.message);
}

async function addTeacher() {
    const d = {
        name: document.getElementById('t_name').value,
        username: document.getElementById('t_username').value,
        password: document.getElementById('t_password').value,
        email: document.getElementById('t_email').value,
        subject: document.getElementById('t_subject') ? document.getElementById('t_subject').value : '',
        phone: document.getElementById('t_phone').value
    };
    if (!d.name || !d.username || !d.password) { showAlert('addTeacherAlert','Naam, username aur password zaroori hain'); return; }
    const r = await api('add_teacher', d);
    if (r.status === 'success') {
        // Subject + Class assign karo agar diya ho
        const subName = (document.getElementById('t_subject')||{}).value || '';
        const subCode = (document.getElementById('t_subcode')||{}).value || '';
        const classId = (document.getElementById('t_class')||{}).value || '';
        if (subName.trim() && classId && r.teacher_id) {
            await api('add_subject', { subject_name: subName, subject_code: subCode, class_id: classId, teacher_id: r.teacher_id });
        }
        closeModal('addTeacherModal');
        ['t_name','t_username','t_password','t_phone','t_email','t_subject','t_subcode'].forEach(id => { const el=document.getElementById(id); if(el) el.value=''; });
        if(document.getElementById('t_class')) document.getElementById('t_class').value='';
        await refreshDropdowns(); // Naya teacher dropdown mein aaye
        loadTeachers();
    } else showAlert('addTeacherAlert', r.message);
}

async function addClass() {
    const d = {
        class_name: document.getElementById('cl_name').value,
        section: document.getElementById('cl_section').value,
        teacher_id: document.getElementById('cl_teacher').value
    };
    if (!d.class_name) { showAlert('addClassAlert','Class naam zaroori hai'); return; }
    const r = await api('add_class', d);
    if (r.status === 'success') {
        closeModal('addClassModal');
        document.getElementById('cl_name').value='';
        document.getElementById('cl_section').value='';
        await refreshDropdowns(); // Nayi class dropdown mein aaye
        loadClasses();
    } else showAlert('addClassAlert', r.message);
}

async function addSubject() {
    const d = {
        subject_name: document.getElementById('sub_name').value,
        subject_code: document.getElementById('sub_code').value,
        class_id: document.getElementById('sub_class').value,
        teacher_id: document.getElementById('sub_teacher').value
    };
    if (!d.subject_name) { showAlert('addSubjectAlert','Subject naam zaroori hai'); return; }
    const r = await api('add_subject', d);
    if (r.status === 'success') {
        closeModal('addSubjectModal');
        ['sub_name','sub_code'].forEach(id => document.getElementById(id).value='');
        document.getElementById('sub_class').value='';
        document.getElementById('sub_teacher').value='';
        loadSubjects();
    } else showAlert('addSubjectAlert', r.message);
}

async function addAnnouncement() {
    const d = {
        title: document.getElementById('ann_title').value,
        content: document.getElementById('ann_content').value,
        target: document.getElementById('ann_target').value
    };
    if (!d.title || !d.content) { showAlert('addAnnouncementAlert','Title aur content zaroori hain'); return; }
    const r = await api('add_announcement', d);
    if (r.status === 'success') {
        closeModal('addAnnouncementModal');
        document.getElementById('ann_title').value='';
        document.getElementById('ann_content').value='';
        loadAnnouncements();
    } else showAlert('addAnnouncementAlert', r.message);
}

async function deleteRecord(type, id) {
    if (!confirm(type + ' delete karna chahte ho?')) return;
    const r = await api('delete_record', { type, id });
    if (r.status === 'success') {
        await refreshDropdowns();
        const reload = { student: loadStudents, teacher: loadTeachers, class: loadClasses, subject: loadSubjects, announcement: loadAnnouncements };
        reload[type]?.();
    } else alert('Delete failed: ' + (r.message||'unknown error'));
}
// ===== REPORT MODULE =====
let rptClassesLoaded = false;
let rptSubjectsLoaded = false;

async function loadReportFilters() {
    if (!rptClassesLoaded) {
        const r = await api('get_classes');
        const sel = document.getElementById('rpt-class');
        if (r.data?.length) {
            r.data.forEach(c => {
                const o = document.createElement('option');
                o.value = c.id;
                o.textContent = c.class_name + ' ' + (c.section||'');
                sel.appendChild(o);
            });
        }
        rptClassesLoaded = true;
    }
    if (!rptSubjectsLoaded) {
        const r = await api('get_subjects');
        const sel = document.getElementById('rpt-subject');
        if (r.data?.length) {
            r.data.forEach(s => {
                const o = document.createElement('option');
                o.value = s.id;
                o.textContent = s.subject_name;
                sel.appendChild(o);
            });
        }
        rptSubjectsLoaded = true;
    }
    updateReportFilters();
}

function updateReportFilters() {
    const type = document.getElementById('rpt-type').value;
    const classF = document.querySelector('.rpt-class-filter');
    const subjF = document.querySelector('.rpt-subject-filter');
    classF.style.display = ['students','marks','attendance'].includes(type) ? '' : 'none';
    subjF.style.display = ['marks'].includes(type) ? '' : 'none';
}

async function generateReport() {
    const type    = document.getElementById('rpt-type').value;
    const classId = document.getElementById('rpt-class').value;
    const subjId  = document.getElementById('rpt-subject').value;
    const from    = document.getElementById('rpt-from').value;
    const to      = document.getElementById('rpt-to').value;

    document.getElementById('rpt-output-card').style.display = '';
    document.getElementById('rpt-loading').style.display = '';
    document.getElementById('rpt-content').style.display = 'none';

    let html = '';
    const now = new Date().toLocaleDateString('en-IN', {day:'2-digit',month:'long',year:'numeric'});

    if (type === 'students') {
        const r = await api('get_students');
        let data = r.data || [];
        if (classId) data = data.filter(s => String(s.class_id) === classId);
        document.getElementById('rpt-output-title').innerHTML = '<i class="fas fa-user-graduate"></i> Students Report';
        html = buildReportHTML('Students Report', now, `
            <table class="rpt-table">
                <thead><tr><th>#</th><th>Name</th><th>Roll No.</th><th>Class</th><th>Email</th><th>Phone</th><th>Joined</th></tr></thead>
                <tbody>${data.map((s,i)=>`<tr>
                    <td>${i+1}</td><td><strong>${s.name}</strong></td>
                    <td>${s.roll_number||'—'}</td>
                    <td>${s.class_name ? s.class_name+' '+s.section : '—'}</td>
                    <td>${s.email||'—'}</td><td>${s.phone||'—'}</td>
                    <td>${s.created_at ? new Date(s.created_at).toLocaleDateString('en-IN') : '—'}</td>
                </tr>`).join('')}</tbody>
            </table>
            <p class="rpt-summary">Total Students: <strong>${data.length}</strong></p>
        `);
    } else if (type === 'marks') {
        const r = await api('get_all_marks');
        let data = r.data || [];
        if (classId) data = data.filter(m => String(m.class_id) === classId);
        if (subjId) data = data.filter(m => String(m.subject_id) === subjId);
        document.getElementById('rpt-output-title').innerHTML = '<i class="fas fa-star"></i> Marks / Result Report';
        html = buildReportHTML('Marks & Result Report', now, `
            <table class="rpt-table">
                <thead><tr><th>#</th><th>Student</th><th>Subject</th><th>Marks</th><th>Max</th><th>%</th><th>Grade</th><th>Exam</th></tr></thead>
                <tbody>${data.map((m,i)=>{
                    const pct = m.total_marks ? Math.round(m.marks_obtained/m.total_marks*100) : 0;
                    const grade = pct>=90?'A+':pct>=80?'A':pct>=70?'B+':pct>=60?'B':pct>=50?'C':'F';
                    return `<tr>
                        <td>${i+1}</td><td><strong>${m.sname||m.student_name||'—'}</strong></td>
                        <td>${m.subject_name||'—'}</td>
                        <td style="text-align:center">${m.marks_obtained}</td>
                        <td style="text-align:center">${m.total_marks||100}</td>
                        <td style="text-align:center">${pct}%</td>
                        <td style="text-align:center"><span style="font-weight:700;color:${pct>=50?'#2dc653':'#e63946'}">${grade}</span></td>
                        <td>${m.exam_type||'—'}</td>
                    </tr>`;
                }).join('')}</tbody>
            </table>
            <p class="rpt-summary">Total Records: <strong>${data.length}</strong></p>
        `);
    } else if (type === 'attendance') {
        const r = await api('get_all_attendance');
        let data = r.data || [];
        if (classId) data = data.filter(a => String(a.class_id) === classId);
        if (from) data = data.filter(a => a.date >= from);
        if (to)   data = data.filter(a => a.date <= to);
        const present = data.filter(a=>a.status==='present').length;
        const absent  = data.filter(a=>a.status==='absent').length;
        document.getElementById('rpt-output-title').innerHTML = '<i class="fas fa-calendar-check"></i> Attendance Report';
        html = buildReportHTML('Attendance Report', now, `
            <table class="rpt-table">
                <thead><tr><th>#</th><th>Student</th><th>Class</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>${data.map((a,i)=>`<tr>
                    <td>${i+1}</td><td><strong>${a.student_name||'—'}</strong></td>
                    <td>${a.class_name ? a.class_name+' '+a.section : '—'}</td>
                    <td>${a.date ? new Date(a.date).toLocaleDateString('en-IN') : '—'}</td>
                    <td><span style="font-weight:700;color:${a.status==='present'?'#2dc653':'#e63946'}">${a.status?.toUpperCase()||'—'}</span></td>
                </tr>`).join('')}</tbody>
            </table>
            <p class="rpt-summary">Total: <strong>${data.length}</strong> &nbsp;|&nbsp; Present: <strong style="color:#2dc653">${present}</strong> &nbsp;|&nbsp; Absent: <strong style="color:#e63946">${absent}</strong> &nbsp;|&nbsp; Attendance Rate: <strong>${data.length?Math.round(present/data.length*100):0}%</strong></p>
        `);
    } else if (type === 'teachers') {
        const r = await api('get_teachers');
        const data = r.data || [];
        document.getElementById('rpt-output-title').innerHTML = '<i class="fas fa-chalkboard-teacher"></i> Teachers Report';
        html = buildReportHTML('Teachers Report', now, `
            <table class="rpt-table">
                <thead><tr><th>#</th><th>Name</th><th>Username</th><th>Subject</th><th>Email</th><th>Phone</th></tr></thead>
                <tbody>${data.map((t,i)=>`<tr>
                    <td>${i+1}</td><td><strong>${t.name}</strong></td>
                    <td>${t.username||'—'}</td><td>${t.subject||'—'}</td>
                    <td>${t.email||'—'}</td><td>${t.phone||'—'}</td>
                </tr>`).join('')}</tbody>
            </table>
            <p class="rpt-summary">Total Teachers: <strong>${data.length}</strong></p>
        `);
    } else if (type === 'announcements') {
        const r = await api('get_announcements');
        let data = r.data || [];
        if (from) data = data.filter(a => a.created_at && a.created_at.slice(0,10) >= from);
        if (to)   data = data.filter(a => a.created_at && a.created_at.slice(0,10) <= to);
        const targets = [...new Set(data.map(a=>a.target||'All'))];
        document.getElementById('rpt-output-title').innerHTML = '<i class="fas fa-bullhorn"></i> Announcements Report';
        html = buildReportHTML('Announcements Report', now, `
            <table class="rpt-table">
                <thead><tr><th>#</th><th>Title</th><th>Content</th><th>Target</th><th>Date</th></tr></thead>
                <tbody>${data.map((a,i)=>`<tr>
                    <td>${i+1}</td>
                    <td><strong>${a.title||'—'}</strong></td>
                    <td style="max-width:300px;white-space:pre-wrap">${a.content||'—'}</td>
                    <td><span style="background:#1b2a3b;padding:2px 8px;border-radius:10px;font-size:11px;color:#f0c040">${a.target||'All'}</span></td>
                    <td>${a.created_at ? new Date(a.created_at).toLocaleDateString('en-IN') : '—'}</td>
                </tr>`).join('')}</tbody>
            </table>
            <p class="rpt-summary">Total Announcements: <strong>${data.length}</strong> &nbsp;|&nbsp; Targets: <strong>${targets.join(', ')||'—'}</strong></p>
        `);
    }

    document.getElementById('rpt-loading').style.display = 'none';
    document.getElementById('rpt-content').style.display = '';
    document.getElementById('rpt-content').innerHTML = html;
}

function buildReportHTML(title, date, tableHTML) {
    return `
        <div class="rpt-header-block">
            <div style="display:flex;align-items:center;gap:16px">
                <div style="font-size:40px">🎓</div>
                <div>
                    <h2 style="margin:0;color:var(--gold)">Student Management System</h2>
                    <p style="margin:0;color:var(--text-muted);font-size:13px">Academic Report</p>
                </div>
            </div>
            <div style="text-align:right">
                <h3 style="margin:0;color:#fff">${title}</h3>
                <p style="margin:0;color:var(--text-muted);font-size:13px">Generated: ${date}</p>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,0.08);margin:16px 0">
        ${tableHTML}`;
}

function printReport() {
    const content = document.getElementById('rpt-content').innerHTML;
    const title = document.getElementById('rpt-output-title').innerText;
    const w = window.open('', '_blank');
    w.document.write(`<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>${title} — Student Management System</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: Arial, sans-serif; font-size: 13px; color: #111; background: #fff; padding: 30px; }
  .rpt-header-block { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
  .rpt-header-block h2 { color: #b8860b; font-size: 20px; }
  .rpt-header-block h3 { color: #111; font-size: 16px; }
  .rpt-header-block p { color: #666; font-size: 11px; }
  hr { border: none; border-top: 2px solid #b8860b; margin: 12px 0; }
  .rpt-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  .rpt-table th { background: #1b2a3b; color: #fff; padding: 8px 10px; text-align: left; font-size: 12px; }
  .rpt-table td { padding: 7px 10px; border-bottom: 1px solid #e0e0e0; }
  .rpt-table tr:nth-child(even) td { background: #f9f9f9; }
  .rpt-summary { margin-top: 16px; padding: 10px 14px; background: #f0f0f0; border-left: 4px solid #b8860b; font-size: 13px; }
  @media print {
    body { padding: 15px; }
    button { display: none !important; }
  }
</style>
</head><body>
${content}
<div style="margin-top:40px;text-align:center;color:#aaa;font-size:11px">
  — Student Management System — Printed on ${new Date().toLocaleString('en-IN')} —
</div>
<script>window.onload=function(){window.print();}<\/script>
</body></html>`);
    w.document.close();
}

// Report CSS injection
const rptStyle = document.createElement('style');
rptStyle.textContent = `
  .rpt-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .rpt-table th { background: rgba(240,165,0,0.15); color: var(--gold); padding: 10px 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 12px; text-transform: uppercase; letter-spacing: .05em; }
  .rpt-table td { padding: 9px 12px; border-bottom: 1px solid rgba(255,255,255,0.05); color: #ccc; }
  .rpt-table tr:hover td { background: rgba(255,255,255,0.03); }
  .rpt-summary { margin-top: 16px; padding: 10px 14px; background: rgba(240,165,0,0.07); border-left: 3px solid var(--gold); border-radius: 4px; color: #ccc; font-size: 13px; }
  .rpt-header-block { display: flex; justify-content: space-between; align-items: center; padding: 4px 0 8px; }
`;
document.head.appendChild(rptStyle);

</script>
</body>
</html>
