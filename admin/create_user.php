<?php
require_once '../config/db.php';

// --- 1. CREATE USER ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_user_btn'])) {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email    = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$password')";
    if ($conn->query($sql)) {
        echo "<script>alert('User waa la daray!'); window.location.href='manage_users.php';</script>";
    }
}

// --- 2. UPDATE USER ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user_btn'])) {
    $id = intval($_POST['user_id']);
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email    = $conn->real_escape_string($_POST['email']);

    $sql = "UPDATE users SET fullname='$fullname', email='$email' WHERE id=$id";
    if ($conn->query($sql)) {
        echo "<script>alert('User waa la cusboonaysiiyey!'); window.location.href='manage_users.php';</script>";
    }
}

// --- 3. DELETE USER ---
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: manage_users.php");
}

// --- 4. READ USERS ---
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div style="font-family: sans-serif; padding: 20px;">
    <h2 style="color: #2d3436;">Guest Accounts Management (CRUD)</h2>

    <div style="max-width: 100%; border: 1px solid #eee; padding: 20px; border-radius: 10px; background: #fafafa; margin-bottom: 30px;">
        <h4 style="margin-top: 0;">Add New Guest</h4>
        <form action="" method="POST" style="display: flex; gap: 10px; align-items: flex-end;">
            <div style="flex: 1;">
                <label style="font-size: 12px; font-weight: bold;">Full Name</label>
                <input type="text" name="fullname" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
            </div>
            <div style="flex: 1;">
                <label style="font-size: 12px; font-weight: bold;">Email</label>
                <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
            </div>
            <div style="flex: 1;">
                <label style="font-size: 12px; font-weight: bold;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
            </div>
            <button type="submit" name="create_user_btn" style="background: #d4af37; color: white; border: none; padding: 11px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">ADD USER</button>
        </form>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
        <thead style="background: #2d3436; color: white;">
            <tr>
                <th style="padding: 12px; text-align: left;">ID</th>
                <th style="padding: 12px; text-align: left;">Full Name</th>
                <th style="padding: 12px; text-align: left;">Email</th>
                <th style="padding: 12px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($u = $users->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;"><?=$u['id']?></td>
                <td style="padding: 12px;"><?=$u['fullname']?></td>
                <td style="padding: 12px;"><?=$u['email']?></td>
                <td style="padding: 12px;">
                    <button onclick='openEditModal(<?= json_encode($u) ?>)' style="background: #0984e3; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Edit</button>
                    <a href="?delete_id=<?=$u['id']?>" onclick="return confirm('Ma hubtaa?')" style="background: #d63031; color: white; padding: 5px 10px; border-radius: 3px; text-decoration: none; font-size: 13px;">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 25px; border-radius: 10px; width: 400px;">
        <h3>Update User Details</h3>
        <form method="POST">
            <input type="hidden" name="user_id" id="edit_id">
            <label>Full Name</label>
            <input type="text" name="fullname" id="edit_fullname" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;">
            <label>Email Address</label>
            <input type="email" name="email" id="edit_email" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;">
            
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" onclick="closeModal()" style="padding: 10px; background: #ccc; border: none; border-radius: 5px; cursor: pointer;">Cancel</button>
                <button type="submit" name="update_user_btn" style="padding: 10px; background: #2d3436; color: white; border: none; border-radius: 5px; cursor: pointer;">Update User</button>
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
function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>