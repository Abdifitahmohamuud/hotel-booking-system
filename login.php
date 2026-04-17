<?php
session_start();
require_once 'config/db.php';

// --- OTP AJAX ENDPOINTS ---
if (isset($_POST['action']) && $_POST['action'] == 'save_login_otp') {
    $_SESSION['login_otp'] = $_POST['otp'];
    echo "saved"; exit;
}
if (isset($_POST['action']) && $_POST['action'] == 'verify_login_otp') {
    if (isset($_SESSION['login_otp']) && $_POST['otp'] == $_SESSION['login_otp']) {
        $_SESSION['user_id'] = $_SESSION['temp_id'];
        unset($_SESSION['login_otp']);
        echo "correct";
    } else { echo "wrong"; }
    exit;
}

// --- LOGIN FORM PROCESSING ---
$error       = "";
$show_otp_ui = false;
$user_email  = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && !isset($_POST['action'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Fadlan geli email sax ah!";
    } elseif (empty($password)) {
        $error = "Fadlan geli password-ka!";
    } else {
        $safe_email = $conn->real_escape_string($email);
        $result     = $conn->query("SELECT * FROM users WHERE email='$safe_email'");

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['temp_id'] = $user['id'];
                $user_email = $email;
                $show_otp_ui = true;
            } else {
                $error = "Password-ka waa khaldan yahay!";
            }
        } else {
            $error = "Email-kan nidaamka kama jiro!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Grand Horizon Hotel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
    <script>(function(){ emailjs.init("4z4Qql9L-4BNI42k2"); })();</script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background-color: #f4f7f6;
        }
        .login-wrapper {
            display: flex; width: 920px; height: 560px;
            background: white; border-radius: 20px;
            overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.12);
        }
        .left-panel {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80') center/cover;
            position: relative; color: white;
            padding: 40px; display: flex; flex-direction: column; justify-content: flex-end;
        }
        .left-panel::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.75), rgba(0,0,0,0.1));
        }
        .left-panel-content { position: relative; z-index: 1; }
        .left-panel h2 { font-size: 2rem; font-weight: 700; letter-spacing: 1px; margin-bottom: 8px; }
        .left-panel p  { opacity: 0.85; font-weight: 300; font-size: 0.95rem; }
        .right-panel {
            flex: 1; padding: 50px 45px;
            display: flex; flex-direction: column; justify-content: center;
        }
        .panel-title { margin-bottom: 30px; }
        .panel-title h3 { font-size: 1.6rem; font-weight: 700; color: #2d3436; }
        .panel-title p  { color: #636e72; font-size: 0.88rem; margin-top: 5px; }
        .error-box {
            background: #fce4ec; border-left: 4px solid #d63031;
            border-radius: 8px; padding: 12px 15px;
            color: #721c24; font-size: 0.88rem;
            margin-bottom: 20px; display: flex; gap: 8px; align-items: center;
        }
        .fg { margin-bottom: 18px; }
        .fg label { display: block; margin-bottom: 7px; font-weight: 600; color: #2d3436; font-size: 0.85rem; }
        .fc {
            width: 100%; padding: 13px 15px;
            border: 1.5px solid #dfe6e9; border-radius: 10px;
            font-family: 'Poppins', sans-serif; font-size: 0.93rem;
            background: #fafafa; transition: all 0.3s;
        }
        .fc:focus { outline: none; border-color: #d4af37; background: white; box-shadow: 0 0 0 3px rgba(212,175,55,0.1); }
        .fc.err   { border-color: #d63031; background: #fff5f5; }
        .forgot-link { text-align: right; margin-bottom: 22px; }
        .forgot-link a { color: #d4af37; text-decoration: none; font-size: 0.83rem; font-weight: 500; }
        .btn-signin {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #2d3436, #1e272e);
            color: white; border: none; border-radius: 10px;
            font-weight: 700; font-size: 0.97rem;
            cursor: pointer; letter-spacing: 0.5px;
            transition: transform 0.2s, box-shadow 0.3s;
        }
        .btn-signin:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
        .footer-links { margin-top: 25px; text-align: center; font-size: 0.88rem; color: #636e72; }
        .footer-links a { color: #d4af37; font-weight: 700; text-decoration: none; }

        /* OTP Section */
        .otp-section { text-align: center; }
        .otp-section h3 { color: #2d3436; font-size: 1.3rem; margin-bottom: 10px; }
        .otp-section p  { color: #636e72; font-size: 0.88rem; margin-bottom: 25px; }
        .otp-input {
            width: 100%; padding: 16px; text-align: center;
            font-size: 1.8rem; letter-spacing: 12px;
            border: 2px solid #d4af37; border-radius: 12px;
            outline: none; font-family: 'Poppins', sans-serif;
            color: #2d3436; background: #fffdf0;
        }
        .otp-status { margin-top: 12px; font-weight: 600; font-size: 0.9rem; min-height: 22px; }
        .back-btn { background: none; border: none; color: #b2bec3; cursor: pointer; font-size: 0.85rem; margin-top: 15px; font-family: 'Poppins', sans-serif; }
        .back-btn:hover { color: #636e72; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="left-panel-content">
            <h2>Welcome Back</h2>
            <p>Sign in to manage your bookings and enjoy world-class service at Grand Horizon.</p>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">

        <!-- LOGIN FORM -->
        <div id="loginFormSection" style="<?= $show_otp_ui ? 'display:none' : '' ?>">
            <div class="panel-title">
                <h3>Member Login</h3>
                <p>Please enter your credentials to continue</p>
            </div>

            <?php if ($error): ?>
                <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="" method="POST" id="loginForm" onsubmit="return validateLoginForm()">
                <div class="fg">
                    <label>Email Address</label>
                    <input type="email" name="email" id="l_email" class="fc <?= ($error && !$show_otp_ui) ? 'err' : '' ?>"
                           placeholder="you@email.com"
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>
                <div class="fg">
                    <label>Password</label>
                    <input type="password" name="password" id="l_pass" class="fc <?= ($error && !$show_otp_ui) ? 'err' : '' ?>"
                           placeholder="••••••••">
                </div>
                <div class="forgot-link"><a href="#">Forgot Password?</a></div>
                <button type="submit" class="btn-signin">SIGN IN →</button>
            </form>

            <div class="footer-links">
                Don't have an account? <a href="signup.php">Create one</a>
            </div>
        </div>

        <!-- OTP SECTION -->
        <div id="otpSection" class="otp-section" style="<?= $show_otp_ui ? '' : 'display:none' ?>">
            <div style="font-size:2.5rem; margin-bottom:10px;">📧</div>
            <h3>Verify Your Identity</h3>
            <p>Waxaan koodh u dirnay email-kaaga:<br><strong style="color:#2d3436;"><?= htmlspecialchars($user_email) ?></strong></p>
            <input type="number" id="otpInput" class="otp-input" placeholder="_ _ _ _ _" oninput="verifyLoginOTP(this.value)" maxlength="5">
            <div class="otp-status" id="otpStatus"></div>
            <button onclick="window.location.reload()" class="back-btn">← Ku Noqo Login-ka</button>
        </div>

    </div>
</div>

<script>
function validateLoginForm() {
    let email = document.getElementById('l_email').value.trim();
    let pass  = document.getElementById('l_pass').value;
    let valid = true;
    document.querySelectorAll('.fc').forEach(el => el.classList.remove('err'));
    if (!email || !email.includes('@')) { document.getElementById('l_email').classList.add('err'); valid = false; }
    if (!pass) { document.getElementById('l_pass').classList.add('err'); valid = false; }
    if (!valid) alert('Fadlan geli email iyo password sax ah!');
    return valid;
}

<?php if ($show_otp_ui): ?>
window.onload = function() {
    const otp       = Math.floor(10000 + Math.random() * 90000);
    const userEmail = "<?= $user_email ?>";
    const fd = new FormData();
    fd.append('action', 'save_login_otp'); fd.append('otp', otp);
    fetch('', { method: 'POST', body: fd });
    emailjs.send('service_oqh2kup', 'template_7jupr8g', { to_email: userEmail, otp: otp })
           .then(() => { document.getElementById('otpStatus').innerText = "✅ Koodhka waa la diray!"; document.getElementById('otpStatus').style.color = '#27ae60'; })
           .catch(err => { alert("EmailJS Error: " + err.text); });
};
<?php endif; ?>

function verifyLoginOTP(val) {
    if (val.length === 5) {
        const status = document.getElementById('otpStatus');
        status.style.color = '#636e72'; status.innerText = "Xaqiijinaya...";
        const fd = new FormData();
        fd.append('action', 'verify_login_otp'); fd.append('otp', val);
        fetch('', { method: 'POST', body: fd }).then(r => r.text()).then(data => {
            if (data.trim() === "correct") {
                status.style.color = '#27ae60'; status.innerText = "✅ Waad guulaysatay! Wareejinaya...";
                localStorage.setItem("user_session", JSON.stringify({ isLoggedIn: true, email: "<?= $user_email ?>", loginTime: new Date().toLocaleString() }));
                setTimeout(() => window.location.href = "home.php", 800);
            } else {
                status.style.color = '#d63031'; status.innerText = "❌ Koodhku waa khaldan yahay!";
                document.getElementById('otpInput').style.borderColor = '#d63031';
            }
        });
    }
}
</script>
</body>
</html>