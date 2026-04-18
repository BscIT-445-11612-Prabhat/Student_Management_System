<?php
require_once '../includes/config.php';
if (!isLoggedIn('student')) redirect('../index.php');

$student_id = (int)$_SESSION['user_id'];
$student    = $conn->query("SELECT s.*, c.class_name, c.section FROM students s LEFT JOIN classes c ON s.class_id=c.id WHERE s.id=$student_id")->fetch_assoc();

// Stats
$total_marks   = $conn->query("SELECT COUNT(*) as c FROM marks WHERE student_id=$student_id")->fetch_assoc()['c'];
$avg_marks_r   = $conn->query("SELECT AVG((marks_obtained/total_marks)*100) as avg FROM marks WHERE student_id=$student_id")->fetch_assoc();
$avg_marks     = $avg_marks_r['avg'] ? round($avg_marks_r['avg'], 1) : 0;
$present_count = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE student_id=$student_id AND status='Present'")->fetch_assoc()['c'];
$total_att     = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE student_id=$student_id")->fetch_assoc()['c'];
$att_pct       = $total_att ? round(($present_count / $total_att) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard — Student Management System</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">🎓</div>
        <h2>Student Management System</h2>
        <span class="role-badge badge-student">Student Panel</span>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar avatar-student"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
        <div class="user-info">
            <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <small><?= ($student['class_name'] ?? '') . ' ' . ($student['section'] ?? '') ?></small>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-title">Main</div>
        <a class="nav-item active" onclick="showSection('dashboard')"><i class="fas fa-th-large"></i> Dashboard</a>
        <div class="nav-section-title">Academics</div>
        <a class="nav-item" onclick="showSection('marks')"><i class="fas fa-star"></i> My Marks</a>
        <a class="nav-item" onclick="showSection('attendance')"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a class="nav-item" onclick="showSection('subjects')"><i class="fas fa-book"></i> My Subjects</a>
        <div class="nav-section-title">Info</div>
        <a class="nav-item" onclick="showSection('announcements')"><i class="fas fa-bullhorn"></i> Announcements</a>
        <a class="nav-item" onclick="showSection('profile')"><i class="fas fa-user"></i> My Profile</a>
    </nav>
    <div class="sidebar-footer">
        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
    </div>
</aside>

<div class="main-content">
    <div class="topbar">
        <div>
            <h1 id="page-title">My Dashboard</h1>
            <p id="page-sub">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</p>
        </div>
        <div class="topbar-right">
            <div class="topbar-date" id="clock"></div>
        </div>
    </div>

    <div class="page-body">

        <!-- Dashboard -->
        <div class="section active" id="sec-dashboard">
            <div class="stats-grid">
                <div class="stat-card gold">
                    <div class="stat-icon icon-gold"><i class="fas fa-star"></i></div>
                    <div class="stat-value"><?= $avg_marks ?>%</div>
                    <div class="stat-label">Average Score</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon icon-green"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-value"><?= $att_pct ?>%</div>
                    <div class="stat-label">Attendance</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon icon-blue"><i class="fas fa-clipboard-list"></i></div>
                    <div class="stat-value"><?= $total_marks ?></div>
                    <div class="stat-label">Exams Recorded</div>
                </div>
            </div>

            <div class="grid-2">
                <div class="card">
                    <div class="card-header"><h3><i class="fas fa-user text-gold"></i> My Profile</h3></div>
                    <div class="card-body">
                        <div style="display:flex;gap:16px;align-items:center;margin-bottom:20px">
                            <div style="width:60px;height:60px;border-radius:16px;background:rgba(240,165,0,0.2);display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;color:var(--gold-light)">
                                <?= strtoupper(substr($student['name'],0,1)) ?>
                            </div>
                            <div>
                                <div style="font-size:18px;font-weight:700;color:var(--white)"><?= htmlspecialchars($student['name']) ?></div>
                                <div style="color:var(--text-muted);font-size:13px">Roll: <?= $student['roll_number'] ?? '—' ?></div>
                            </div>
                        </div>
                        <?php $fields = ['email'=>'Email','phone'=>'Phone','class_name'=>'Class','section'=>'Section','date_of_birth'=>'Date of Birth']; ?>
                        <?php foreach($fields as $key=>$label): if($student[$key] ?? null): ?>
                        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);font-size:13px">
                            <span class="text-muted"><?= $label ?></span>
                            <strong><?= htmlspecialchars($student[$key]) ?></strong>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h3><i class="fas fa-chart-bar text-gold"></i> Performance Summary</h3></div>
                    <div class="card-body" id="perf-summary">Loading...</div>
                </div>
            </div>
        </div>

        <!-- Marks -->
        <div class="section" id="sec-marks">
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-star"></i> My Marks</h3></div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                    <table>
                        <thead><tr><th>#</th><th>Subject</th><th>Exam</th><th>Marks</th><th>Percentage</th><th>Grade</th></tr></thead>
                        <tbody id="marks-body"><tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance -->
        <div class="section" id="sec-attendance">
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-calendar-check"></i> My Attendance</h3></div>
                <div class="card-body">
                    <div style="display:flex;gap:16px;margin-bottom:24px">
                        <div style="flex:1;background:rgba(45,198,83,0.1);border:1px solid rgba(45,198,83,0.25);border-radius:12px;padding:16px;text-align:center">
                            <div style="font-size:24px;font-weight:700;color:var(--green)" id="pres-count">—</div>
                            <div style="font-size:12px;color:var(--text-muted)">Present</div>
                        </div>
                        <div style="flex:1;background:rgba(230,57,70,0.1);border:1px solid rgba(230,57,70,0.25);border-radius:12px;padding:16px;text-align:center">
                            <div style="font-size:24px;font-weight:700;color:var(--red)" id="abs-count">—</div>
                            <div style="font-size:12px;color:var(--text-muted)">Absent</div>
                        </div>
                        <div style="flex:1;background:rgba(240,165,0,0.1);border:1px solid rgba(240,165,0,0.25);border-radius:12px;padding:16px;text-align:center">
                            <div style="font-size:24px;font-weight:700;color:var(--gold)" id="late-count">—</div>
                            <div style="font-size:12px;color:var(--text-muted)">Late</div>
                        </div>
                        <div style="flex:1;background:rgba(72,149,239,0.1);border:1px solid rgba(72,149,239,0.25);border-radius:12px;padding:16px;text-align:center">
                            <div style="font-size:24px;font-weight:700;color:var(--blue)" id="att-pct-disp">—</div>
                            <div style="font-size:12px;color:var(--text-muted)">Attendance %</div>
                        </div>
                    </div>
                    <div class="table-responsive">
                    <table>
                        <thead><tr><th>#</th><th>Date</th><th>Status</th></tr></thead>
                        <tbody id="att-body"><tr><td colspan="3" style="text-align:center;padding:30px;color:var(--text-muted)">Loading...</td></tr></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subjects -->
        <div class="section" id="sec-subjects">
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-book"></i> My Subjects</h3></div>
                <div class="card-body" id="subjects-body">Loading...</div>
            </div>
        </div>

        <!-- Announcements -->
        <div class="section" id="sec-announcements">
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-bullhorn"></i> Announcements</h3></div>
                <div class="card-body" id="ann-body">Loading...</div>
            </div>
        </div>

        <!-- Profile -->
        <div class="section" id="sec-profile">
            <div class="card" style="max-width:500px">
                <div class="card-header"><h3><i class="fas fa-user"></i> My Profile</h3></div>
                <div class="card-body">
                    <div style="text-align:center;margin-bottom:24px">
                        <div style="width:80px;height:80px;border-radius:20px;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:inline-flex;align-items:center;justify-content:center;font-size:36px;font-weight:700;color:var(--navy);margin-bottom:12px">
                            <?= strtoupper(substr($student['name'],0,1)) ?>
                        </div>
                        <div style="font-size:20px;font-weight:700;color:var(--white)"><?= htmlspecialchars($student['name']) ?></div>
                        <div class="text-muted" style="font-size:13px">Roll: <?= $student['roll_number'] ?? '—' ?></div>
                    </div>
                    <?php foreach($fields as $key=>$label): ?>
                    <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border);font-size:14px">
                        <span class="text-muted"><?= $label ?></span>
                        <strong><?= htmlspecialchars($student[$key] ?? '—') ?></strong>
                    </div>
                    <?php endforeach; ?>
                    <?php if($student['address']): ?>
                    <div style="padding:12px 0;font-size:14px">
                        <span class="text-muted">Address</span>
                        <p style="margin-top:4px"><?= htmlspecialchars($student['address']) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function updateClock() {
    document.getElementById('clock').textContent = new Date().toLocaleString('en-IN', { weekday:'short', year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' });
}
updateClock(); setInterval(updateClock, 1000);

const titles = { dashboard:['My Dashboard','Your academic overview'], marks:['My Marks','All recorded marks'], attendance:['My Attendance','Attendance records'], subjects:['My Subjects','Current subjects'], announcements:['Announcements','School notices'], profile:['My Profile','Your information'] };

function showSection(s) {
    document.querySelectorAll('.section').forEach(el=>el.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(el=>el.classList.remove('active'));
    document.getElementById('sec-'+s).classList.add('active');
    event.currentTarget?.classList.add('active');
    document.getElementById('page-title').textContent = titles[s][0];
    document.getElementById('page-sub').textContent   = titles[s][1];
    loaders[s]?.();
}

async function api(action) {
    const fd = new FormData(); fd.append('action', action);
    const res = await fetch('api.php', { method: 'POST', body: fd });
    return res.json();
}

const loaders = { marks: loadMarks, attendance: loadAttendance, subjects: loadSubjects, announcements: loadAnnouncements, dashboard: loadPerfSummary };

function getGrade(pct) {
    if (pct >= 90) return { g: 'A+', c: 'text-green' };
    if (pct >= 80) return { g: 'A',  c: 'text-green' };
    if (pct >= 70) return { g: 'B+', c: 'text-gold' };
    if (pct >= 60) return { g: 'B',  c: 'text-gold' };
    if (pct >= 50) return { g: 'C',  c: 'text-gold' };
    return { g: 'F', c: 'text-red' };
}

async function loadMarks() {
    const r = await api('get_marks');
    const tbody = document.getElementById('marks-body');
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)"><i class="fas fa-star" style="font-size:30px;opacity:0.3;display:block;margin-bottom:10px"></i>No marks recorded yet</td></tr>'; return; }
    tbody.innerHTML = r.data.map((m,i)=>{
        const pct = Math.round((m.marks_obtained/m.total_marks)*100);
        const {g,c} = getGrade(pct);
        return `<tr>
            <td>${i+1}</td>
            <td><strong>${m.subject_name}</strong><br><small class="text-muted">${m.exam_type}</small></td>
            <td><span class="badge badge-info">${m.exam_type}</span></td>
            <td><strong>${m.marks_obtained}/${m.total_marks}</strong></td>
            <td>
                <strong class="${c}">${pct}%</strong>
                <div class="progress-bar" style="width:100px;margin-top:4px"><div class="progress-fill" style="width:${pct}%"></div></div>
            </td>
            <td><strong class="${c}">${g}</strong></td>
        </tr>`;
    }).join('');
}

async function loadAttendance() {
    const r = await api('get_attendance');
    const tbody = document.getElementById('att-body');
    let present=0, absent=0, late=0;
    if (!r.data?.length) { tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:40px;color:var(--text-muted)">No attendance records</td></tr>'; }
    else {
        r.data.forEach(a => { if(a.status==='Present') present++; else if(a.status==='Absent') absent++; else late++; });
        tbody.innerHTML = r.data.map((a,i)=>`
            <tr><td>${i+1}</td><td>${a.date}</td><td><span class="badge badge-${a.status.toLowerCase()}">${a.status}</span></td></tr>`).join('');
    }
    document.getElementById('pres-count').textContent = present;
    document.getElementById('abs-count').textContent  = absent;
    document.getElementById('late-count').textContent = late;
    const total = present + absent + late;
    document.getElementById('att-pct-disp').textContent = total ? Math.round((present/total)*100) + '%' : '—';
}

async function loadSubjects() {
    const r = await api('get_subjects');
    const box = document.getElementById('subjects-body');
    if (!r.data?.length) { box.innerHTML='<div class="empty-state"><i class="fas fa-book"></i><p>No subjects assigned</p></div>'; return; }
    box.innerHTML = `<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px">` +
        r.data.map(s=>`
            <div style="padding:18px;border:1px solid var(--border);border-radius:12px;background:var(--card-bg)">
                <div style="font-size:16px;font-weight:700;color:var(--white);margin-bottom:6px">${s.subject_name}</div>
                <div style="font-size:12px;color:var(--gold)">${s.subject_code||''}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:8px"><i class="fas fa-chalkboard-teacher"></i> ${s.teacher_name||'—'}</div>
            </div>`).join('') + '</div>';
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

async function loadPerfSummary() {
    const r = await api('get_marks');
    const box = document.getElementById('perf-summary');
    if (!r.data?.length) { box.innerHTML='<div class="empty-state"><i class="fas fa-chart-bar"></i><p>No data yet</p></div>'; return; }
    const bySubject = {};
    r.data.forEach(m => {
        if (!bySubject[m.subject_name]) bySubject[m.subject_name] = [];
        bySubject[m.subject_name].push((m.marks_obtained / m.total_marks) * 100);
    });
    box.innerHTML = Object.entries(bySubject).map(([sub, scores])=>{
        const avg = Math.round(scores.reduce((a,b)=>a+b,0)/scores.length);
        const {g,c} = getGrade(avg);
        return `<div style="margin-bottom:14px">
            <div style="display:flex;justify-content:space-between;margin-bottom:5px;font-size:13px">
                <span>${sub}</span>
                <strong class="${c}">${avg}% (${g})</strong>
            </div>
            <div class="progress-bar"><div class="progress-fill" style="width:${avg}%"></div></div>
        </div>`;
    }).join('');
}

loadPerfSummary();
</script>
</body>
</html>
