<?php
require_once '../config/db.php';

$message  = "";
$msg_type = "";

// --- 1. CREATE ADMIN ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_admin_btn'])) {
    $username = trim($conn->real_escape_string($_POST['username']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $is_super = isset($_POST['is_super']) ? 1 : 0;

    if (empty($username) || strlen($username) < 3) {
        $message = "Username-ku waa inuu ka badan yahay 3 xaraf!"; $msg_type = "error";
    } elseif (strlen($password) < 6) {
        $message = "Password-ku waa inuu ka badan yahay 6 xaraf!"; $msg_type = "error";
    } elseif ($password !== $confirm) {
        $message = "Labada password isma waafaqaan!"; $msg_type = "error";
    } else {
        $check = $conn->query("SELECT id FROM admins WHERE username='$username'");
        if ($check->num_rows > 0) {
            $message = "Username-kan ($username) horeba waa la isticmaalay!"; $msg_type = "error";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO admins (username, password, is_super) VALUES ('$username', '$hashed', $is_super)";
            if ($conn->query($sql)) {
                $message = "Admin cusub si guul leh ayaa loogu daray!"; $msg_type = "success";
            } else {
                $message = "Khalad database: " . $conn->error; $msg_type = "error";
            }
        }
    }
}

// --- 2. UPDATE ADMIN ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_admin_btn'])) {
    $id       = intval($_POST['admin_id']);
    $username = trim($conn->real_escape_string($_POST['username']));
    $is_super = isset($_POST['is_super']) ? 1 : 0;

    if (empty($username)) {
        echo "<script>alert('Fadlan geli username!');</script>";
    } else {
        if ($conn->query("UPDATE admins SET username='$username', is_super=$is_super WHERE id=$id")) {
            echo "<script>alert('Admin waa la cusboonaysiiyey!'); window.location='home.php?page=create_admin';</script>";
            exit();
        }
    }
}

// --- 3. DELETE ADMIN (HALKAN AYAA MUHIIM AH) ---
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM admins WHERE id=$id");
    // Hubi in link-ga window.location uu sax yahay
    echo "<script>window.location='home.php?page=create_admin';</script>";
    exit();
}

// --- 4. READ ADMINS ---
$admins = $conn->query("SELECT * FROM admins ORDER BY id DESC");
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
    .btn-add { background: #2d3436; color: white; border: none; padding: 12px 22px; border-radius: 8px; cursor: pointer; font-weight: 700; white-space: nowrap; transition: background 0.3s; height: 44px; }
    .btn-add:hover { background: #1e282a; }
    .users-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.04); }
    .users-table th { background: #2d3436; color: white; padding: 14px 15px; text-align: left; font-weight: 600; }
    .users-table td { padding: 13px 15px; border-bottom: 1px solid #f0f0f0; color: #636e72; }
    .btn-icon { padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 600; border: none; cursor: pointer; text-decoration: none; }
    .super-badge { padding: 3px 8px; border-radius: 10px; font-size: 0.7rem; font-weight: 700; }
    .badge-super  { background: #ffeeba; color: #856404; }
    .badge-admin  { background: #cce5ff; color: #004085; }
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
    .modal-box { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
    .pw-strength { height: 4px; border-radius: 4px; margin-top: 5px; background: #eee; transition: 0.3s; }
</style>

<div class="add-user-card">
    <h3 style="margin:0 0 18px; color:#2d3436;">👤 Admin Accounts Management</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msg_type ?>">
            <?= $msg_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" id="adminForm" onsubmit="return validateAdminForm()">
        <div class="add-user-form">
            <div class="fg">
                <label>Username <span style="color:#d63031">*</span></label>
                <input type="text" name="username" id="adm_user" class="fc" placeholder="username">
            </div>
            <div class="fg">
                <label>Password <span style="color:#d63031">*</span></label>
                <input type="password" name="password" id="adm_pass" class="fc" placeholder="Min. 6 chars" oninput="checkStrength(this.value)">
                <div class="pw-strength" id="pw_bar"></div>
            </div>
            <div class="fg">
                <label>Confirm Password <span style="color:#d63031">*</span></label>
                <input type="password" name="confirm_password" id="adm_confirm" class="fc" placeholder="Repeat password">
            </div>
            <div style="margin-bottom: 12px;">
                <label style="display:flex; align-items:center; gap:5px; font-size:0.85rem; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="is_super" value="1"> Super?
                </label>
            </div>
            <button type="submit" name="create_admin_btn" class="btn-add">🚀 CREATE</button>
        </div>
    </form>
</div>

<table class="users-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Username</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($admins && $admins->num_rows > 0): ?>
            <?php while ($a = $admins->fetch_assoc()): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td style="font-weight:600; color:#2d3436;">@<?= htmlspecialchars($a['username']) ?></td>
                <td>
                    <span class="super-badge <?= $a['is_super'] ? 'badge-super' : 'badge-admin' ?>">
                        <?= $a['is_super'] ? '⭐ Super Admin' : '👤 Admin' ?>
                    </span>
                </td>
                <td style="display:flex; gap:6px;">
                    <button onclick='openEditModal(<?= json_encode($a) ?>)' class="btn-icon" style="background:#e1f5fe; color:#0984e3;">✏️ Edit</button>
                    <a href="home.php?page=create_admin&delete_id=<?= $a['id'] ?>" onclick="return confirm('Ma hubtaa inaad tirtirto admin-kan?')" class="btn-icon" style="background:#fce4ec; color:#d63031;">🗑️ Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" style="text-align:center; padding:30px; color:#aaa;">Ma jiraan admins diiwaansan.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <h3 style="margin-top:0;">✏️ Update Admin Account</h3>
        <form method="POST">
            <input type="hidden" name="admin_id" id="edit_id">
            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:7px; font-weight:600;">Username</label>
                <input type="text" name="username" id="edit_username" class="fc" required>
            </div>
            <div style="margin-bottom:15px;">
                <label style="display:flex; align-items:center; gap:10px; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="is_super" id="edit_is_super" value="1"> Grant Super Admin Rights
                </label>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                <button type="button" onclick="closeModal()" style="padding:10px 15px; background:#eee; border:none; border-radius:8px; cursor:pointer;">Cancel</button>
                <button type="submit" name="update_admin_btn" style="padding:10px 15px; background:#2d3436; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:700;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(admin) {
    document.getElementById('edit_id').value = admin.id;
    document.getElementById('edit_username').value = admin.username;
    document.getElementById('edit_is_super').checked = admin.is_super == 1;
    document.getElementById('editModal').style.display = 'flex';
}

function closeModal() { document.getElementById('editModal').style.display = 'none'; }
window.onclick = e => { if (e.target === document.getElementById('editModal')) closeModal(); }

function validateAdminForm() {
    let user = document.getElementById('adm_user').value.trim();
    let pass = document.getElementById('adm_pass').value;
    let conf = document.getElementById('adm_confirm').value;
    if (user.length < 3 || pass.length < 6 || pass !== conf) {
        alert('Fadlan xogta u geli si sax ah (Pass-ku waa inuu 6 xaraf ka badnaadaa, labaduna isku mid noqdaan)');
        return false;
    }
    return true;
}

function checkStrength(val) {
    const bar = document.getElementById('pw_bar');
    if (val.length === 0) bar.style.width = '0%';
    else if (val.length < 5) { bar.style.background = '#d63031'; bar.style.width = '30%'; }
    else if (val.length < 8) { bar.style.background = '#e67e22'; bar.style.width = '60%'; }
    else { bar.style.background = '#27ae60'; bar.style.width = '100%'; }
}
</script>