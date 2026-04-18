<?php
require_once '../includes/config.php';
if (!isLoggedIn('teacher')) redirect('../index.php');

$teacher_id = (int)$_SESSION['user_id'];
$teacher    = $conn->query("SELECT * FROM teachers WHERE id=$teacher_id")->fetch_assoc();

// Stats
$my_subjects   = $conn->query("SELECT COUNT(*) as c FROM subjects WHERE teacher_id=$teacher_id")->fetch_assoc()['c'];
$my_classes    = $conn->query("SELECT COUNT(DISTINCT class_id) as c FROM subjects WHERE teacher_id=$teacher_id")->fetch_assoc()['c'];
$marks_entered = $conn->query("SELECT COUNT(*) as c FROM marks WHERE entered_by=$teacher_id")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard — Student Management System</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">🎓</div>
        <h2>Student Management System</h2>
        <span class="role-badge badge-teacher">Teacher Panel</span>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar avatar-teacher"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
        <div class="user-info">
            <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <small><?= htmlspecialchars($teacher['subject'] ?? 'Teacher') ?></small>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-title">Main</div>
        <a class="nav-item active" onclick="showSection('dashboard')"><i class="fas fa-th-large"></i> Dashboard</a>
        <div class="nav-section-title">Academic</div>
        <a class="nav-item" onclick="showSection('my-students')"><i class="fas fa-user-graduate"></i> My Students</a>
        <a class="nav-item" onclick="showSection('marks')"><i class="fas fa-star"></i> Enter Marks</a>
        <a class="nav-item" onclick="showSection('attendance')"><i class="fas fa-calendar-check"></i> Attendance</a>
        <div class="nav-section-title">Info</div>
        <a class="nav-item" onclick="showSection('announcements')"><i class="fas fa-bullhorn"></i> Announcements</a>
    </nav>
    <div class="sidebar-footer">
        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    </div>
</aside>

<div class="main-content">
    <div class="topbar">
        <div>
            <h1 id="page-title">My Dashboard</h1>
            <p id="page-sub">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></p>
        </div>
        <div class="topbar-right">
            <div class="topbar-date" id="clock"></div>
        </div>
    </div>

    <div class="page-body">

        <!-- Dashboard -->
        <div class="section active" id="sec-dashboard">
            <div class="stats-grid">
                <div class="stat-card green">
                    <div class="stat-icon icon-green"><i class="fas fa-book"></i></div>
                    <div class="stat-value"><?= $my_subjects ?></div>
                    <div class="stat-label">My Subjects</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon icon-blue"><i class="fas fa-school"></i></div>
                    <div class="stat-value"><?= $my_classes ?></div>
                    <div class="stat-label">My Classes</div>
                </div>
                <div class="stat-card gold">
                    <div class="stat-icon icon-gold"><i class="fas fa-star"></i></div>
                    <div class="stat-value"><?= $marks_entered ?></div>
                    <div class="stat-label">Marks Entered</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3><i class="fas fa-book text-gold"></i> My Subjects</h3></div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <?php
                    $subs = $conn->query("SELECT sub.*, c.class_name, c.section FROM subjects sub LEFT JOIN classes c ON sub.class_id=c.id WHERE sub.teacher_id=$teacher_id");
                    ?>
                    <table>
                        <thead><tr><th>#</th><th>Subject</th><th>Code</th><th>Class</th></tr></thead>
                        <tbody>
                        <?php $i=1; while($s=$subs->fetch_assoc()): ?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><strong><?= htmlspecialchars($s['subject_name']) ?></strong></td>
                            <td><?= $s['subject_code'] ?></td>
                            <td><?= $s['class_name'] ? $s['class_name'].' '.$s['section'] : '—' ?></td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Students -->
        <div class="section" id="sec-my-students">
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-user-graduate"></i> My Students</h3></div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <table>
                        <thead><tr><th>#</th><th>Name</th><th>Roll</th><th>Class</th><th>Phone</th></tr></thead>
                        <tbody id="my-students-body"><tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Marks -->
        <div class="section" id="sec-marks">
            <div class="grid-2">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-plus text-gold"></i> Enter Marks</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-error" id="marksAlert"></div>
                        <div class="alert alert-success" id="marksSuccess"></div>
                        <div class="form-group"><label>Subject</label><select id="m_subject"><option value="">— Select Subject —</option></select></div>
                        <div class="form-group"><label>Student</label><select id="m_student"><option value="">— Select Student —</option></select></div>
                        <div class="form-row">
                            <div class="form-group"><label>Exam Type</label>
                                <select id="m_exam">
                                    <option value="Unit Test">Unit Test</option>
                                    <option value="Mid Term">Mid Term</option>
                                    <option value="Final">Final</option>
                                </select>
                            </div>
                            <div class="form-group"><label>Total Marks</label><input type="number" id="m_total" value="100"></div>
                        </div>
                        <div class="form-group"><label>Marks Obtained</label><input type="number" id="m_obtained" placeholder="e.g. 85"></div>
                        <div class="form-group"><label>Remarks</label><textarea id="m_remarks" rows="2" placeholder="Optional remarks"></textarea></div>
                        <button class="btn btn-primary" style="width:100%" onclick="submitMarks()"><i class="fas fa-save"></i> Save Marks</button>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h3><i class="fas fa-list text-gold"></i> Recent Marks Entered</h3></div>
                    <div class="card-body" style="padding:0">
                        <div class="table-responsive">
                        <table>
                            <thead><tr><th>Student</th><th>Subject</th><th>Score</th></tr></thead>
                            <tbody id="recent-marks-body"><tr><td colspan="3" style="text-align:center;padding:20px;color:var(--text-muted)">Loading...</td></tr></tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance -->
        <div class="section" id="sec-attendance">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-check"></i> Mark Attendance</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success" id="attSuccess"></div>
                    <div class="form-row" style="margin-bottom:20px">
                        <div class="form-group mb-0">
                            <label>Select Class</label>
                            <select id="att_class" onchange="loadAttStudents()"><option value="">— Select Class —</option></select>
                        </div>
                        <div class="form-group mb-0">
                            <label>Date</label>
                            <input type="date" id="att_date" value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div id="att-students-list" style="display:none">
                        <table>
                            <thead><tr><th>Roll</th><th>Name</th><th>Status</th></tr></thead>
                            <tbody id="att-tbody"></tbody>
                        </table>
                        <button class="btn btn-primary" style="margin-top:16px" onclick="submitAttendance()"><i class="fas fa-check"></i> Save Attendance</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcements -->
        <div class="section" id="sec-announcements">
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-bullhorn"></i> Announcements</h3></div>
                <div class="card-body" id="ann-body">Loading...</div>
            </div>
        </div>

    </div>
</div>

<script>
function updateClock() {
    document.getElementById('clock').textContent = new Date().toLocaleString('en-IN', { weekday:'short', year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' });
}
updateClock(); setInterval(updateClock, 1000);

const titles = { dashboard: ['My Dashboard','Overview of your teaching activities'], 'my-students':['My Students','Students in your classes'], marks:['Enter Marks','Record student marks'], attendance:['Mark Attendance','Record daily attendance'], announcements:['Announcements','School announcements'] };

function showSection(s) {
    document.querySelectorAll('.section').forEach(el=>el.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(el=>el.classList.remove('active'));
    document.getElementById('sec-'+s).classList.add('active');
    event.currentTarget?.classList.add('active');
    document.getElementById('page-title').textContent = titles[s][0];
    document.getElementById('page-sub').textContent   = titles[s][1];
    loaders[s]?.();
}

async function api(action, data={}) {
    const fd = new FormData();
    fd.append('action', action);
    Object.entries(data).forEach(([k,v]) => fd.append(k, v));
    const res = await fetch('api.php', { method: 'POST', body: fd });
    return res.json();
}

const loaders = {
    'my-students': loadMyStudents,
    marks: loadMarksSection,
    attendance: loadAttSection,
    announcements: loadAnnouncements,
};

async function loadMyStudents() {
    const r = await api('get_my_students');
    const tbody = document.getElementById('my-students-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-muted)">No students in your classes</td></tr>'; return; }
    tbody.innerHTML = r.data.map((s,i)=>`
        <tr><td>${i+1}</td><td><strong>${s.name}</strong></td><td>${s.roll_number||'—'}</td><td>${s.class_name} ${s.section}</td><td>${s.phone||'—'}</td></tr>`).join('');
}

async function loadMarksSection() {
    const r = await api('get_my_subjects');
    const sub_sel = document.getElementById('m_subject');
    sub_sel.innerHTML = '<option value="">— Select Subject —</option>';
    if (!r.data || r.data.length === 0) {
        sub_sel.innerHTML = '<option value="" disabled>⚠️ Koi subject assign nahi — Admin se assign karwao</option>';
    } else {
        r.data.forEach(s => sub_sel.add(new Option(s.subject_name + ' (' + s.class_name + ' ' + s.section + ')', s.id)));
    }

    const r2 = await api('get_my_students');
    const st_sel = document.getElementById('m_student');
    st_sel.innerHTML = '<option value="">— Select Student —</option>';
    r2.data?.forEach(s => st_sel.add(new Option(s.name + ' (' + s.roll_number + ')', s.id)));

    loadRecentMarks();
}

async function loadRecentMarks() {
    const r = await api('get_my_marks');
    const tbody = document.getElementById('recent-marks-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:20px;color:var(--text-muted)">None yet</td></tr>'; return; }
    tbody.innerHTML = r.data.map(m=>`<tr><td>${m.student_name}</td><td>${m.subject_name}</td><td><strong class="text-gold">${m.marks_obtained}/${m.total_marks}</strong></td></tr>`).join('');
}

async function submitMarks() {
    const d = { subject_id: m_subject.value, student_id: m_student.value, exam_type: m_exam.value, total_marks: m_total.value, marks_obtained: m_obtained.value, remarks: m_remarks.value };
    if (!d.subject_id || !d.student_id || !d.marks_obtained) { showAlert('marksAlert','Please fill all required fields'); return; }
    const r = await api('add_marks', d);
    if (r.status === 'success') { document.getElementById('marksSuccess').className='alert alert-success show'; document.getElementById('marksSuccess').textContent='Marks saved!'; setTimeout(()=>document.getElementById('marksSuccess').classList.remove('show'),3000); loadRecentMarks(); m_obtained.value=''; m_remarks.value=''; }
    else showAlert('marksAlert', r.message);
}

async function loadAttSection() {
    const r = await api('get_my_classes');
    const sel = document.getElementById('att_class');
    sel.innerHTML = '<option value="">— Select Class —</option>';
    if (!r.data || r.data.length === 0) {
        sel.innerHTML = '<option value="" disabled>⚠️ Koi class assign nahi — Admin se class assign karwao</option>';
        return;
    }
    r.data.forEach(c => sel.add(new Option(c.class_name + ' ' + c.section, c.id)));
}

async function loadAttStudents() {
    const class_id = document.getElementById('att_class').value;
    if (!class_id) { document.getElementById('att-students-list').style.display='none'; return; }
    const r = await api('get_students_by_class', { class_id });
    const tbody = document.getElementById('att-tbody');
    if (!r.data?.length) { tbody.innerHTML='<tr><td colspan="3">No students in this class</td></tr>'; }
    else {
        tbody.innerHTML = r.data.map(s=>`
            <tr>
                <td>${s.roll_number||'—'}</td>
                <td>${s.name}</td>
                <td>
                    <select name="att_${s.id}" data-student="${s.id}" style="background:var(--navy2);border:1px solid var(--border);color:var(--text);padding:6px 10px;border-radius:8px;font-family:inherit;font-size:13px">
                        <option value="Present">✅ Present</option>
                        <option value="Absent">❌ Absent</option>
                        <option value="Late">⏰ Late</option>
                    </select>
                </td>
            </tr>`).join('');
    }
    document.getElementById('att-students-list').style.display='block';
}

async function submitAttendance() {
    const class_id = document.getElementById('att_class').value;
    const date = document.getElementById('att_date').value;
    const selects = document.querySelectorAll('[data-student]');
    const records = Array.from(selects).map(sel => ({ student_id: sel.dataset.student, status: sel.value }));
    const r = await api('save_attendance', { class_id, date, records: JSON.stringify(records) });
    if (r.status === 'success') { document.getElementById('attSuccess').className='alert alert-success show'; document.getElementById('attSuccess').textContent='Attendance saved successfully!'; setTimeout(()=>document.getElementById('attSuccess').classList.remove('show'),3000); }
}

async function loadAnnouncements() {
    const r = await api('get_announcements');
    const box = document.getElementById('ann-body');
    if (!r.data?.length) { box.innerHTML='<div class="empty-state"><i class="fas fa-bullhorn"></i><p>No announcements</p></div>'; return; }
    box.innerHTML = r.data.map(a=>`
        <div style="padding:16px;border:1px solid var(--border);border-radius:12px;margin-bottom:12px;background:var(--card-bg)">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                <strong style="color:var(--white)">${a.title}</strong>
                <span class="badge badge-info">${a.target}</span>
            </div>
            <p style="color:var(--text);font-size:13px">${a.content}</p>
            <small class="text-muted" style="margin-top:6px;display:block">${a.created_at}</small>
        </div>`).join('');
}

function showAlert(id, msg) {
    const el = document.getElementById(id);
    el.className = 'alert alert-error show';
    el.textContent = msg;
}
</script>
</body>
</html>
