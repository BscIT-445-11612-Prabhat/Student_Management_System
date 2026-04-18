<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --navy: #0d1b2a;
            --navy2: #1b2a3b;
            --gold: #f0a500;
            --gold-light: #ffc84a;
            --cream: #fdf6ec;
            --white: #ffffff;
            --red: #e63946;
            --green: #2dc653;
            --text-muted: #8899aa;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 50% at 20% 40%, rgba(240,165,0,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 60% 80% at 80% 60%, rgba(13,27,42,0.9) 0%, transparent 70%);
            pointer-events: none;
        }

        .grid-bg {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(240,165,0,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(240,165,0,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            display: flex;
            gap: 0;
            width: 900px;
            max-width: 95vw;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0,0,0,0.6), 0 0 0 1px rgba(240,165,0,0.15);
            animation: slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* LEFT PANEL */
        .branding {
            width: 42%;
            background: linear-gradient(160deg, #1a2e42 0%, #0d1b2a 100%);
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid rgba(240,165,0,0.2);
        }

        .logo-area { }
        .logo-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; margin-bottom: 20px;
            box-shadow: 0 8px 30px rgba(240,165,0,0.3);
        }

        .logo-area h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: var(--white);
            line-height: 1.2;
            margin-bottom: 8px;
        }

        .logo-area p {
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 300;
        }

        .panels-preview {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .panel-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .panel-pill:hover, .panel-pill.active {
            background: rgba(240,165,0,0.12);
            border-color: rgba(240,165,0,0.3);
        }

        .panel-pill .pill-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
        }

        .pill-admin .pill-icon  { background: rgba(230,57,70,0.2); color: #e63946; }
        .pill-teacher .pill-icon{ background: rgba(45,198,83,0.2); color: #2dc653; }
        .pill-student .pill-icon{ background: rgba(240,165,0,0.2); color: var(--gold); }

        .pill-info { }
        .pill-info span { display: block; color: var(--white); font-size: 13px; font-weight: 600; }
        .pill-info small { color: var(--text-muted); font-size: 11px; }

        .tagline {
            color: var(--text-muted);
            font-size: 12px;
            line-height: 1.7;
            border-top: 1px solid rgba(255,255,255,0.07);
            padding-top: 20px;
        }

        /* RIGHT PANEL */
        .login-form-area {
            flex: 1;
            background: #0f1f30;
            padding: 50px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 32px;
        }

        .form-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: var(--white);
            margin-bottom: 6px;
        }

        .form-header p { color: var(--text-muted); font-size: 14px; }

        /* Role Tabs */
        .role-tabs {
            display: flex;
            gap: 6px;
            margin-bottom: 28px;
            background: rgba(255,255,255,0.04);
            padding: 5px;
            border-radius: 12px;
        }

        .role-tab {
            flex: 1;
            padding: 9px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: var(--text-muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .role-tab.active {
            background: var(--gold);
            color: var(--navy);
            font-weight: 700;
        }

        .role-tab:hover:not(.active) { color: var(--white); }

        /* Form */
        .form-group { margin-bottom: 20px; position: relative; }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-group input:focus {
            border-color: var(--gold);
            background: rgba(240,165,0,0.06);
            box-shadow: 0 0 0 3px rgba(240,165,0,0.12);
        }

        .form-group input::placeholder { color: rgba(255,255,255,0.2); }

        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 13px;
            padding: 0;
        }

        .hint-text {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 5px;
        }

        .hint-text code {
            background: rgba(240,165,0,0.15);
            color: var(--gold-light);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            border: none;
            border-radius: 10px;
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
            margin-top: 8px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(240,165,0,0.35);
        }

        .btn-login:active { transform: translateY(0); }

        .btn-login .spinner {
            display: none;
            width: 18px; height: 18px;
            border: 2px solid rgba(13,27,42,0.3);
            border-top-color: var(--navy);
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .alert {
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            display: none;
        }

        .alert.error { background: rgba(230,57,70,0.15); color: #ff8a94; border: 1px solid rgba(230,57,70,0.3); }
        .alert.success { background: rgba(45,198,83,0.15); color: #6effa0; border: 1px solid rgba(45,198,83,0.3); }
        .alert.show { display: block; animation: fadeIn 0.3s ease; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 680px) {
            .branding { display: none; }
            .login-wrapper { width: 100%; border-radius: 0; min-height: 100vh; }
            .login-form-area { padding: 40px 28px; }
        }
    </style>
</head>
<body>
<div class="grid-bg"></div>

<div class="login-wrapper">
    <!-- Branding -->
    <div class="branding">
        <div class="logo-area">
            <div class="logo-icon">🎓</div>
            <h1>Student Management<br>System</h1>
            <p>Unified academic management platform</p>
        </div>

        <div class="panels-preview">
            <div class="panel-pill pill-admin active" onclick="selectRole('admin')">
                <div class="pill-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="pill-info">
                    <span>Admin Panel</span>
                    <small>Full system control</small>
                </div>
            </div>
            <div class="panel-pill pill-teacher" onclick="selectRole('teacher')">
                <div class="pill-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <div class="pill-info">
                    <span>Teacher Panel</span>
                    <small>Marks & attendance</small>
                </div>
            </div>
            <div class="panel-pill pill-student" onclick="selectRole('student')">
                <div class="pill-icon"><i class="fas fa-user-graduate"></i></div>
                <div class="pill-info">
                    <span>Student Panel</span>
                    <small>Grades & schedule</small>
                </div>
            </div>
        </div>

        <div class="tagline">
            Student Management System brings together administration, teaching staff, and students in one seamless academic ecosystem.
        </div>
    </div>

    <!-- Login Form -->
    <div class="login-form-area">
        <div class="form-header">
            <h2>Welcome Back</h2>
            <p>Sign in to your account to continue</p>
        </div>

        <div class="role-tabs">
            <button class="role-tab active" onclick="selectRole('admin')" id="tab-admin">
                <i class="fas fa-shield-alt"></i> Admin
            </button>
            <button class="role-tab" onclick="selectRole('teacher')" id="tab-teacher">
                <i class="fas fa-chalkboard-teacher"></i> Teacher
            </button>
            <button class="role-tab" onclick="selectRole('student')" id="tab-student">
                <i class="fas fa-user-graduate"></i> Student
            </button>
        </div>

        <div class="alert error" id="alertBox"></div>

        <div class="form-group">
            <label>Username</label>
            <div class="input-wrap">
                <i class="fas fa-user"></i>
                <input type="text" id="username" placeholder="Enter your username" autocomplete="username">
            </div>
            <div class="hint-text" id="hint-username"></div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" placeholder="Enter your password" autocomplete="current-password">
                <button class="toggle-pass" onclick="togglePass()" type="button">
                    <i class="fas fa-eye" id="eye-icon"></i>
                </button>
            </div>
            <div class="hint-text" id="hint-password"></div>
        </div>

        <button class="btn-login" onclick="doLogin()" id="loginBtn">
            <span id="btnText">Sign In</span>
            <div class="spinner" id="spinner"></div>
        </button>
    </div>
</div>

<script>
let currentRole = 'admin';

const hints = {
    admin:   { user: 'e.g. <code>admin</code>', pass: 'Password: <code>admin123</code>' },
    teacher: { user: 'e.g. <code>john</code>', pass: 'Password: <code>t[name]123</code> e.g. <code>tjohn123</code>' },
    student: { user: 'e.g. <code>alice</code>', pass: 'Password: <code>[name]123</code> e.g. <code>alice123</code>' }
};

function selectRole(role) {
    currentRole = role;
    document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.panel-pill').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + role).classList.add('active');
    document.querySelector('.pill-' + role)?.classList.add('active');
    document.getElementById('hint-username').innerHTML = hints[role].user;
    document.getElementById('hint-password').innerHTML = hints[role].pass;
    document.getElementById('alertBox').classList.remove('show');
    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
}

function togglePass() {
    const inp = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        inp.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

function showAlert(msg) {
    const box = document.getElementById('alertBox');
    box.textContent = msg;
    box.className = 'alert error show';
}

async function doLogin() {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();

    if (!username || !password) { showAlert('Please enter username and password.'); return; }

    const btn = document.getElementById('loginBtn');
    document.getElementById('btnText').style.display = 'none';
    document.getElementById('spinner').style.display = 'block';
    btn.disabled = true;

    try {
        const fd = new FormData();
        fd.append('username', username);
        fd.append('password', password);
        fd.append('role', currentRole);

        const res  = await fetch('login.php', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.status === 'success') {
            window.location.href = data.redirect;
        } else {
            showAlert(data.message || 'Login failed.');
        }
    } catch(e) {
        showAlert('Server error. Please try again.');
    } finally {
        document.getElementById('btnText').style.display = 'block';
        document.getElementById('spinner').style.display = 'none';
        btn.disabled = false;
    }
}

document.addEventListener('keydown', e => { if (e.key === 'Enter') doLogin(); });
selectRole('admin');
</script>
</body>
</html>
