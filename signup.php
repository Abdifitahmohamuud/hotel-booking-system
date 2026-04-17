<?php
session_start();
require_once 'config/db.php';

// --- OTP AJAX ENDPOINTS ---
if (isset($_POST['action']) && $_POST['action'] == 'save_otp') {
    $_SESSION['otp_code'] = $_POST['otp'];
    echo "saved"; exit;
}
if (isset($_POST['action']) && $_POST['action'] == 'check_otp') {
    echo (isset($_SESSION['otp_code']) && $_POST['otp'] == $_SESSION['otp_code']) ? "correct" : "wrong";
    exit;
}

// --- SIGNUP FORM PROCESSING ---
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fullname'])) {
    $fullname     = trim($conn->real_escape_string($_POST['fullname']));
    $email        = trim($conn->real_escape_string($_POST['email']));
    $pass         = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // --- Backend Validation ---
    if (strlen($fullname) < 2)                              $errors[] = "Magaca buuxa waa inuu ka badan yahay 2 xaraf!";
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) $errors[] = "Fadlan geli email sax ah!";
    if (strlen($pass) < 6)                                   $errors[] = "Password-ku waa inuu ka badan yahay 6 xaraf!";
    if ($pass !== $confirm_pass)                             $errors[] = "Labada password isma waafaqaan!";

    if (empty($errors)) {
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $errors[] = "Email-kan ($email) horeba waa la isticmaalay!";
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            if ($conn->query("INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$hashed')")) {
                unset($_SESSION['otp_code']);
                echo "<script>alert('🎉 Hambalyo! Koontadaada si guul leh ayaa loo sameeyey. Hadda gal!'); window.location='login.php';</script>";
                exit();
            } else {
                $errors[] = "Khalad database: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Grand Horizon Hotel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
    <script>(function(){ emailjs.init("4z4Qql9L-4BNI42k2"); })();</script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh; display: flex;
            align-items: center; justify-content: center;
            background-color: #f4f7f6;
        }
        .signup-wrapper {
            display: flex; width: 980px;
            background: white; border-radius: 20px;
            overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.12);
        }
        .left-panel {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80') center/cover;
            position: relative; color: white; padding: 50px;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            text-align: center; min-height: 620px;
        }
        .left-panel::before { content: ''; position: absolute; inset: 0; background: rgba(0,0,0,0.52); }
        .left-panel-content { position: relative; z-index: 1; }
        .left-panel h1 { font-size: 2.8rem; font-weight: 800; margin-bottom: 15px; }
        .left-panel p  { font-size: 1rem; opacity: 0.85; line-height: 1.7; }
        .right-panel { flex: 1; padding: 45px 50px; display: flex; flex-direction: column; justify-content: center; overflow-y: auto; }
        .panel-title { margin-bottom: 28px; }
        .panel-title h2 { font-size: 1.7rem; font-weight: 700; color: #2d3436; }
        .panel-title p  { color: #636e72; font-size: 0.88rem; margin-top: 5px; }
        .errors-box {
            background: #fce4ec; border-left: 4px solid #d63031;
            border-radius: 8px; padding: 12px 16px; margin-bottom: 20px;
            color: #721c24; font-size: 0.85rem;
        }
        .errors-box ul { margin: 0; padding-left: 18px; }
        .fg { margin-bottom: 16px; }
        .fg label { display: block; margin-bottom: 7px; font-weight: 600; color: #2d3436; font-size: 0.85rem; }
        .fc {
            width: 100%; padding: 12px 15px;
            border: 1.5px solid #dfe6e9; border-radius: 10px;
            font-family: 'Poppins', sans-serif; font-size: 0.92rem;
            background: #fafafa; transition: all 0.3s;
        }
        .fc:focus { outline: none; border-color: #d4af37; background: white; box-shadow: 0 0 0 3px rgba(212,175,55,0.1); }
        .fc.err { border-color: #d63031; background: #fff5f5; }
        .email-row { position: relative; }
        .email-row .fc { padding-right: 90px; }
        .verify-btn {
            position: absolute; right: 5px; top: 50%; transform: translateY(-50%);
            padding: 8px 14px; background: #d4af37; color: white;
            border: none; border-radius: 7px; cursor: pointer;
            font-size: 0.8rem; font-weight: 700; font-family: 'Poppins', sans-serif;
            transition: background 0.3s;
        }
        .verify-btn:hover { background: #b8962d; }
        .otp-row { margin-bottom: 16px; display: none; }
        .otp-input-field {
            width: 100%; padding: 13px; text-align: center;
            font-size: 1.5rem; letter-spacing: 10px;
            border: 2px solid #d4af37; border-radius: 10px;
            font-family: 'Poppins', sans-serif; background: #fffdf0; outline: none;
        }
        .otp-status { margin-top: 6px; font-size: 0.82rem; font-weight: 600; min-height: 18px; }
        .pw-strength-bar { height: 4px; border-radius: 4px; background: #eee; margin-top: 6px; transition: all 0.3s; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .btn-signup {
            width: 100%; padding: 14px; margin-top: 5px;
            background: #cccccc; color: white; border: none; border-radius: 10px;
            font-weight: 700; font-size: 0.97rem; cursor: not-allowed;
            transition: all 0.3s; letter-spacing: 0.5px;
        }
        .btn-signup.active { background: linear-gradient(135deg, #d4af37, #b8962d); cursor: pointer; }
        .btn-signup.active:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(212,175,55,0.35); }
        .footer-links { margin-top: 22px; text-align: center; font-size: 0.88rem; color: #636e72; }
        .footer-links a { color: #d4af37; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
<div class="signup-wrapper">
    <!-- LEFT -->
    <div class="left-panel">
        <div class="left-panel-content">
            <h1>Join Us</h1>
            <p>Create your Grand Horizon account and start your luxury journey. Exclusive deals, seamless bookings, and world-class service await.</p>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="right-panel">
        <div class="panel-title">
            <h2>Create Account</h2>
            <p>Fill out the form below to get started</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="errors-box">
                <strong>⚠️ Fadlan sax khaladaadkan:</strong>
                <ul>
                    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="signupForm" action="" method="POST" onsubmit="return validateSignupForm()">
            <div class="fg">
                <label>Full Name <span style="color:#d63031">*</span></label>
                <input type="text" name="fullname" id="s_name" class="fc <?= (isset($_POST['fullname']) && strlen(trim($_POST['fullname'])) < 2) ? 'err' : '' ?>"
                       placeholder="Enter your full name" minlength="2"
                       value="<?= isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '' ?>">
            </div>

            <div class="fg">
                <label>Email Address <span style="color:#d63031">*</span></label>
                <div class="email-row">
                    <input type="email" name="email" id="s_email" class="fc"
                           placeholder="you@email.com"
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    <button type="button" id="sendOtpBtn" class="verify-btn" onclick="sendOTP()">Verify</button>
                </div>
            </div>

            <!-- OTP Row -->
            <div class="otp-row" id="otpRow">
                <input type="number" id="otpInput" class="otp-input-field" placeholder="_ _ _ _ _" oninput="checkOTP(this.value)" maxlength="5">
                <div class="otp-status" id="otpStatus"></div>
            </div>

            <div class="grid-2">
                <div class="fg">
                    <label>Password <span style="color:#d63031">*</span></label>
                    <input type="password" name="password" id="s_pass" class="fc" placeholder="Min. 6 characters" oninput="checkPWStrength(this.value)">
                    <div class="pw-strength-bar" id="pwBar"></div>
                </div>
                <div class="fg">
                    <label>Confirm Password <span style="color:#d63031">*</span></label>
                    <input type="password" name="confirm_password" id="s_confirm" class="fc" placeholder="Re-enter password">
                </div>
            </div>

            <button type="submit" id="submitBtn" class="btn-signup" disabled>CREATE ACCOUNT</button>
        </form>

        <div class="footer-links">
            Already have an account? <a href="login.php">Sign In</a>
        </div>
    </div>
</div>

<script>
function validateSignupForm() {
    let name    = document.getElementById('s_name').value.trim();
    let email   = document.getElementById('s_email').value.trim();
    let pass    = document.getElementById('s_pass').value;
    let confirm = document.getElementById('s_confirm').value;
    let valid = true;
    document.querySelectorAll('.fc').forEach(el => el.classList.remove('err'));

    if (name.length < 2) { document.getElementById('s_name').classList.add('err'); valid = false; }
    if (!email.includes('@')) { document.getElementById('s_email').classList.add('err'); valid = false; }
    if (pass.length < 6) { document.getElementById('s_pass').classList.add('err'); valid = false; }
    if (pass !== confirm) {
        document.getElementById('s_confirm').classList.add('err');
        alert('Labada password isma waafaqaan!');
        return false;
    }
    if (!valid) { alert('Fadlan buuxi dhammaan xogaha si sax ah!'); }
    return valid;
}

function sendOTP() {
    const email = document.getElementById('s_email').value.trim();
    const btn   = document.getElementById('sendOtpBtn');
    if (!email || !email.includes('@')) { alert('Fadlan geli email sax ah!'); return; }

    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    btn.disabled  = true;

    const otp = Math.floor(10000 + Math.random() * 90000);
    const fd  = new URLSearchParams();
    fd.append('action', 'save_otp'); fd.append('otp', otp);

    fetch('', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: fd })
    .then(() => emailjs.send('service_oqh2kup', 'template_7jupr8g', { to_email: email, otp: otp }))
    .then(() => {
        document.getElementById('otpRow').style.display = 'block';
        btn.innerHTML = '✅ Sent';
        alert('Koodhka xaqiijinta email-kaaga ayaa loogu diray!');
    })
    .catch(err => {
        alert('EmailJS Error: ' + err.text);
        btn.disabled = false; btn.innerHTML = 'Retry';
    });
}

function checkOTP(val) {
    if (val.length === 5) {
        const status = document.getElementById('otpStatus');
        status.style.color = '#636e72'; status.innerText = 'Xaqiijinaya...';
        const fd = new URLSearchParams();
        fd.append('action', 'check_otp'); fd.append('otp', val);
        fetch('', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: fd })
        .then(r => r.text())
        .then(data => {
            if (data.trim() === 'correct') {
                status.style.color = '#27ae60'; status.innerText = '✅ Email waa la xaqiijiyey!';
                document.getElementById('otpInput').style.borderColor = '#27ae60';
                const btn = document.getElementById('submitBtn');
                btn.disabled = false; btn.classList.add('active');
            } else {
                status.style.color = '#d63031'; status.innerText = '❌ Koodhku waa khaldan yahay!';
                document.getElementById('otpInput').style.borderColor = '#d63031';
            }
        });
    }
}

function checkPWStrength(val) {
    const bar = document.getElementById('pwBar');
    if (val.length === 0)     { bar.style.background='#eee'; bar.style.width='0%'; }
    else if (val.length < 4)  { bar.style.background='#d63031'; bar.style.width='25%'; }
    else if (val.length < 6)  { bar.style.background='#e67e22'; bar.style.width='50%'; }
    else if (val.length < 10) { bar.style.background='#27ae60'; bar.style.width='75%'; }
    else                       { bar.style.background='#00b894'; bar.style.width='100%'; }
}
</script>
</body>
</html>