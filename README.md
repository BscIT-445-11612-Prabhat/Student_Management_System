# EduTrack - Student Management System

## ✅ SIRF YEH KARO - SETUP IN 2 STEPS

### Step 1: Folder XAMPP mein daalo
`sms` folder ko copy karo yahan:
```
C:\xampp\htdocs\sms\
```

### Step 2: Browser mein open karo
```
http://localhost/sms/
```

**BAS! Database aur tables automatically ban jaayenge.**

---

## 🔑 Login Credentials

| Role    | Username  | Password     |
|---------|-----------|--------------|
| Admin   | admin     | admin123     |
| Teacher | john      | tjohn123     |
| Teacher | sarah     | tsarah123    |
| Student | alice     | alice123     |
| Student | bob       | bob123       |

---

## ⚠️ Agar phir bhi error aaye

**"Server error. Please try again."** = MySQL band hai
→ XAMPP Control Panel mein **MySQL** ka **Start** button dabao

**MySQL password set hai?**
→ `includes/config.php` mein line 7 pe apna password likhein:
```php
define('DB_PASS', 'aapka_password_yahan');
```

---

## 📁 Project Structure
```
sms/
├── index.php              ← Login Page
├── login.php              ← Login Handler
├── logout.php             ← Logout
├── includes/
│   └── config.php         ← DB Config (AUTO-SETUP)
├── admin/
│   ├── dashboard.php      ← Admin Panel
│   └── api.php            ← Admin API
├── teacher/
│   ├── dashboard.php      ← Teacher Panel
│   └── api.php            ← Teacher API
├── student/
│   ├── dashboard.php      ← Student Panel
│   └── api.php            ← Student API
└── assets/css/
    └── dashboard.css      ← Styles
```
