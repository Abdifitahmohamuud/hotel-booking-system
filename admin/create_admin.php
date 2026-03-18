<div style="max-width: 500px; border: 1px solid #eee; padding: 25px; border-radius: 10px; background: #fafafa;">
    <h3 style="margin-top: 0;">Add New Admin User</h3>
    <form action="" method="POST">
        <div style="margin-bottom: 15px;">
            <input type="text" name="username" placeholder="Username" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="email" name="email" placeholder="Email Address" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <input type="password" name="password" placeholder="Password" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;">
        </div>
        <div style="margin-bottom: 20px;">
            <label><input type="checkbox" name="is_super"> Super Admin Rights</label>
        </div>
        <button type="submit" style="width: 100%; background: #2d3436; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold;">Create Admin Account</button>
    </form>
</div>

<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $email    = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Hubi haddii checkbox-ka la doortay (1 ama 0)
    $is_super = isset($_POST['is_super']) ? 1 : 0;

    $sql = "INSERT INTO admins (username, email, password, is_super) VALUES ('$username', '$email', '$password', '$is_super')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Admin cusub waa la kordhiyey!'); ';</script>";
    } else {
        echo "Khalad: " . $conn->error;
    }
}
$conn->close();
?>