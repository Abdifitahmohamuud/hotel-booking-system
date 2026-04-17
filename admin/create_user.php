<?php
require_once '../config/db.php';

$message  = "";
$msg_type = "";

// --- 1. CREATE USER ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_user_btn'])) {
    $fullname = trim($conn->real_escape_string($_POST['fullname']));
    $email    = trim($conn->real_escape_string($_POST['email']));
    $password = $_POST['password'];

    if (empty($fullname) || strlen($fullname) < 2) {
        $message = "Fadlan geli magaca buuxa (minimum 2 xaraf)!"; $msg_type = "error";
    } elseif (empty($email) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $message = "Fadlan geli email sax ah!"; $msg_type = "error";
    } elseif (strlen($password) < 6) {
        $message = "Password-ku waa inuu ka badan yahay 6 xaraf!"; $msg_type = "error";
    } else {
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $message = "Email-kan ($email) horeba waa la isticmaalay!"; $msg_type = "error";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            if ($conn->query("INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$hashed')")) {
                $message = "User cusub si guul leh ayaa loogu daray!"; $msg_type = "success";
            } else {
                $message = "Khalad database: " . $conn->error; $msg_type = "error";
            }
        }
    }
}

// --- 2. UPDATE USER ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user_btn'])) {
    $id       = intval($_POST['user_id']);
    $fullname = trim($conn->real_escape_string($_POST['fullname']));
    $email    = trim($conn->real_escape_string($_POST['email']));

    if (empty($fullname) || empty($email)) {
        echo "<script>alert('Fadlan buuxi dhammaan xogaha!');</script>";
    } else {
        if ($conn->query("UPDATE users SET fullname='$fullname', email='$email' WHERE id=$id")) {
            echo "<script>alert('User waa la cusboonaysiiyey!'); window.location='home.php?page=create_user';</script>";
            exit();
        }
    }
}

// --- 3. DELETE USER ---
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM users WHERE id=$id");
    echo "<script>window.location='home.php?page=create_user';</script>";
    exit();
}

// --- 4. READ USERS ---
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<style>
    .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .alert-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .add-user-card { background: #fff; border: 1px solid #eee; padding: 25px 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.04); margin-bottom: 30px; }
    .add-user-form { display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; }
    .fg { flex: 1; min-width: 150px; }
    .fg label { display: block; margin-bottom: 7px; font-weight: 600; color: #2d3436; font-size: 0.85rem; }
    .fc { width: 100%; padding: 11px 14px; border: 1.5px solid #dfe6e9; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box; transition: border-color 0.3s; }
    .fc:focus { border-color: #d4af37; outline: none; }
    .fc.err { border-color: #d63031; }
    .btn-add { background: #d4af37; color: white; border: none; padding: 12px 22px; border-radius: 8px; cursor: pointer; font-weight: 700; white-space: nowrap; transition: background 0.3s; height: 44px; }
    .btn-add:hover { background: #b8962d; }
    .users-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.04); }
    .users-table th { background: #2d3436; color: white; padding: 14px 15px; text-align: left; font-weight: 600; }
    .users-table td { padding: 13px 15px; border-bottom: 1px solid #f0f0f0; color: #636e72; }
    .btn-icon { padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 600; border: none; cursor: pointer; transition: opacity 0.2s; }
    .btn-icon:hover { opacity: 0.8; }
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
    .modal-box { background: white; padding: 30px; border-radius: 15px; width: 430px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
    .modal-box h3 { margin-top: 0; color: #2d3436; border-bottom: 2px solid #f8f9fa; padding-bottom: 12px; }
    .mfg { margin-bottom: 15px; }
    .mfg label { display: block; margin-bottom: 7px; font-weight: 600; color: #2d3436; font-size: 0.9rem; }
</style>

<!-- Add User Card -->
<div class="add-user-card">
    <h3 style="margin:0 0 18px; color:#2d3436;">👥 Guest Accounts Management</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msg_type ?>">
            <?= $msg_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" id="addUserForm" onsubmit="return validateAddUser()">
        <div class="add-user-form">
            <div class="fg">
                <label>Full Name <span style="color:#d63031">*</span></label>
                <input type="text" name="fullname" id="u_name" class="fc" placeholder="e.g. Ahmed Hassan">
            </div>
            <div class="fg">
                <label>Email Address <span style="color:#d63031">*</span></label>
                <input type="email" name="email" id="u_email" class="fc" placeholder="user@email.com">
            </div>
            <div class="fg">
                <label>Password <span style="color:#d63031">*</span></label>
                <input type="password" name="password" id="u_pass" class="fc" placeholder="Min. 6 characters">
            </div>
            <button type="submit" name="create_user_btn" class="btn-add">+ ADD</button>
        </div>
    </form>
</div>

<!-- Users Table -->
<table class="users-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Joined</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($users && $users->num_rows > 0): ?>
            <?php while ($u = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td style="font-weight:600; color:#2d3436;"><?= htmlspecialchars($u['fullname']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                <td style="display:flex; gap:6px;">
                    <button onclick='openEditModal(<?= json_encode($u) ?>)' class="btn-icon" style="background:#e1f5fe; color:#0984e3;">✏️ Edit</button>
                    <a href="?delete_id=<?= $u['id'] ?>" onclick="return confirm('Ma hubtaa inaad tirtirto user-kan?')" class="btn-icon" style="background:#fce4ec; color:#d63031; text-decoration:none;">🗑️ Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center; padding:30px; color:#aaa;">Ma jiraan isticmaalayaal diiwaansan.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Edit Modal -->
<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <h3>✏️ Update Guest Details</h3>
        <form method="POST" onsubmit="return validateEditUser()">
            <input type="hidden" name="user_id" id="edit_id">
            <div class="mfg">
                <label>Full Name <span style="color:#d63031">*</span></label>
                <input type="text" name="fullname" id="edit_fullname" class="fc" required>
            </div>
            <div class="mfg">
                <label>Email Address <span style="color:#d63031">*</span></label>
                <input type="email" name="email" id="edit_email" class="fc" required>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                <button type="button" onclick="closeModal()" style="padding:12px 20px; background:#eee; border:none; border-radius:8px; cursor:pointer; font-weight:500;">Cancel</button>
                <button type="submit" name="update_user_btn" style="padding:12px 20px; background:#2d3436; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:700;">Update User</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(user) {
    document.getElementById('edit_id').value = user.id;
    document.getElementById('edit_fullname').value = user.fullname;
    document.getElementById('edit_email').value = user.email;
    document.getElementById('editModal').style.display = 'flex';
}
function closeModal() { document.getElementById('editModal').style.display = 'none'; }
window.onclick = e => { if (e.target === document.getElementById('editModal')) closeModal(); }

function validateAddUser() {
    let name  = document.getElementById('u_name').value.trim();
    let email = document.getElementById('u_email').value.trim();
    let pass  = document.getElementById('u_pass').value;
    let valid = true;
    document.querySelectorAll('.fc').forEach(el => el.classList.remove('err'));
    if (name.length < 2) { document.getElementById('u_name').classList.add('err'); valid = false; }
    if (!email.includes('@')) { document.getElementById('u_email').classList.add('err'); valid = false; }
    if (pass.length < 6) { document.getElementById('u_pass').classList.add('err'); valid = false; }
    if (!valid) alert('Fadlan buuxi dhammaan xogaha si sax ah!');
    return valid;
}
function validateEditUser() {
    let name  = document.getElementById('edit_fullname').value.trim();
    let email = document.getElementById('edit_email').value.trim();
    if (!name || !email) { alert('Fadlan buuxi dhammaan xogaha!'); return false; }
    return true;
}
</script>