<?php
session_start();
require_once '../config/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // --- Backend Validation ---
    if (empty($username) || empty($password) || $role === "") {
        $error = "Fadlan geli username, password iyo doorkaaga!";
    } else {
        if ($role == 1) {
            // System Admin
            $stmt = $conn->prepare("SELECT id, username, password, is_super FROM admins WHERE username = ?");
        } else {
            // Hotel Admin
            $stmt = $conn->prepare("SELECT id, username, password, hotel_id FROM hotel_admins WHERE username = ?");
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_user'] = $admin['username'];
                $_SESSION['is_super']   = ($role == 1) ? 1 : 0;
                $_SESSION['hotel_id']   = ($role == 0) ? $admin['hotel_id'] : null;
                
                if ($role == 1) {
                    header("Location: super/home.php");
                } else {
                    header("Location: home.php");
                }
                exit();
            } else {
                $error = "Password-ku waa khaldan yahay!";
            }
        } else {
            $error = "Username-kaas nidaamka kama jiro!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Grand Horizon</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('https://images.unsplash.com/photo-1551882547-ff43c63e1c2d?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            position: relative;
        }
        .overlay {
            position: absolute; inset: 0;
            background: rgba(0,0,0,0.65);
        }
        .login-card {
            position: relative; z-index: 2;
            width: 420px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 24px;
            padding: 50px 40px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
            color: white;
            text-align: center;
        }
        .logo-circle {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #d4af37, #b8962d);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 0 30px rgba(212,175,55,0.4);
        }
        .logo-circle span { font-size: 1.8rem; font-weight: 800; color: #1e272e; }
        h2 { font-size: 1.6rem; font-weight: 700; letter-spacing: 2px; margin-bottom: 5px; }
        .subtitle { font-size: 0.8rem; opacity: 0.6; margin-bottom: 35px; text-transform: uppercase; letter-spacing: 1px; }
        .error-box {
            background: rgba(255,82,82,0.2);
            border: 1px solid rgba(255,82,82,0.4);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.88rem;
            color: #ffcdd2;
            text-align: left;
            display: flex; gap: 8px; align-items: center;
        }
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label {
            font-size: 0.72rem; font-weight: 600;
            color: #d4af37; letter-spacing: 1px;
            text-transform: uppercase; margin-bottom: 8px;
            display: block;
        }
        .form-control {
            width: 100%; padding: 14px 16px;
            background: rgba(255,255,255,0.08);
            border: 1.5px solid rgba(255,255,255,0.2);
            border-radius: 10px; color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.3s;
        }
        .form-control:focus { outline: none; border-color: #d4af37; background: rgba(255,255,255,0.12); }
        .form-control::placeholder { color: rgba(255,255,255,0.35); }
        .form-control.err { border-color: #ff5252; }
        .btn-login {
            width: 100%; padding: 15px;
            background: linear-gradient(135deg, #d4af37, #b8962d);
            border: none; border-radius: 12px;
            color: #1e272e; font-weight: 700;
            font-size: 1rem; cursor: pointer;
            letter-spacing: 1px; text-transform: uppercase;
            transition: transform 0.2s, box-shadow 0.3s;
            margin-top: 10px;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(212,175,55,0.4); }
        .btn-login:active { transform: translateY(0); }
        .back-link { margin-top: 25px; }
        .back-link a { color: rgba(255,255,255,0.45); text-decoration: none; font-size: 0.82rem; transition: color 0.3s; }
        .back-link a:hover { color: #d4af37; }
    </style>
</head>
<body>
    <div class="overlay"></div>

    <div class="login-card">
        <div class="logo-circle"><span>GH</span></div>
        <h2>ADMIN ACCESS</h2>
        <p class="subtitle">Grand Horizon Management Portal</p>

        <?php if ($error): ?>
            <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" id="adminLoginForm" onsubmit="return validateLogin()">
            <div class="form-group">
                <label>Doorkaaga (Your Role)</label>
                <select name="role" id="adm_role" class="form-control <?= $error ? 'err' : '' ?>" style="appearance: auto; background-color: #333; color: white;">
                    <option value="">-- Dooro Doorkaaga --</option>
                    <option value="1">System Admin (Super Admin)</option>
                    <option value="0">Hotel Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label>Admin Username</label>
                <input type="text" name="username" id="adm_username" class="form-control <?= $error ? 'err' : '' ?>"
                       placeholder="Enter your username"
                       value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            </div>
            <div class="form-group">
                <label>Security Password</label>
                <input type="password" name="password" id="adm_password" class="form-control <?= $error ? 'err' : '' ?>"
                       placeholder="••••••••">
            </div>
            <button type="submit" class="btn-login">🔐 Enter Dashboard</button>
        </form>

        <div class="back-link">
            <a href="../home.php">← Return to Guest Website</a>
        </div>
    </div>

    <script>
    function validateLogin() {
        let role = document.getElementById('adm_role').value;
        let user = document.getElementById('adm_username').value.trim();
        let pass = document.getElementById('adm_password').value;
        let valid = true;

        document.querySelectorAll('.form-control').forEach(el => el.classList.remove('err'));

        if (!role) { document.getElementById('adm_role').classList.add('err'); valid = false; }
        if (!user) { document.getElementById('adm_username').classList.add('err'); valid = false; }
        if (!pass)  { document.getElementById('adm_password').classList.add('err'); valid = false; }

        if (!valid) alert('Fadlan buuxi dhammaan xogaha (Role, Username iyo Password)!');
        return valid;
    }
    </script>
</body>
</html>