<?php
// super/manage_admins.php
if (!isset($_SESSION['admin_id']) || $_SESSION['is_super'] != 1) exit();
require_once '../../config/db.php';

// Handle Add Hotel Admin
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_admin'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $hotel_id = (int)$_POST['hotel_id'];
    
    // Check if username exists in hotel_admins or admins to avoid confusion
    $check = $conn->query("SELECT id FROM hotel_admins WHERE username = '$username'");
    $check2 = $conn->query("SELECT id FROM admins WHERE username = '$username'");
    if($check->num_rows > 0 || $check2->num_rows > 0) {
        $error = "Username already exists!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO hotel_admins (username, password, hotel_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $username, $hashed_password, $hotel_id);
        if($stmt->execute()) {
            $msg = "Hotel Admin created successfully!";
        } else {
            $error = "Error creating admin: " . $conn->error;
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM hotel_admins WHERE id = $id");
    echo "<script>window.location='home.php?page=manage_admins';</script>";
    exit();
}

// Fetch Admins with their Hotel Names
$admins = $conn->query("
    SELECT a.id, a.username, a.created_at, h.name as hotel_name 
    FROM hotel_admins a 
    JOIN hotels h ON a.hotel_id = h.id 
    ORDER BY a.created_at DESC
");

// Fetch Hotels for the dropdown
$hotels_list = $conn->query("SELECT id, name FROM hotels ORDER BY name ASC");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2>🧑‍💼 Manage Hotel Admins</h2>
</div>

<?php if(isset($msg)) echo "<div style='color:green; background:#e6ffe6; padding:10px; border-radius:5px; margin-bottom:15px;'>✅ $msg</div>"; ?>
<?php if(isset($error)) echo "<div style='color:red; background:#ffe6e6; padding:10px; border-radius:5px; margin-bottom:15px;'>❌ $error</div>"; ?>

<form method="POST" action="home.php?page=manage_admins" style="background:#fff; padding:20px; border-radius:10px; margin-bottom:30px; box-shadow:0 5px 15px rgba(0,0,0,0.05); border:1px solid #eee;">
    <h3 style="margin-top:0; margin-bottom:15px; color:#1a1a2e;">Create New Hotel Admin</h3>
    
    <div style="display:flex; gap:15px; margin-bottom:15px;">
        <input type="text" name="username" placeholder="Admin Username (e.g. jazeera_admin)" required style="flex:1; padding:12px; border:1px solid #ccc; border-radius:5px; font-family:'Poppins';">
        <input type="password" name="password" placeholder="Password" required style="flex:1; padding:12px; border:1px solid #ccc; border-radius:5px; font-family:'Poppins';">
    </div>
    
    <div style="margin-bottom:15px;">
        <select name="hotel_id" required style="width:100%; padding:12px; border:1px solid #ccc; border-radius:5px; font-family:'Poppins';">
            <option value="">-- Select Hotel to Assign --</option>
            <?php while($h = $hotels_list->fetch_assoc()): ?>
                <option value="<?= $h['id'] ?>"><?= htmlspecialchars($h['name']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    
    <button type="submit" name="add_admin" style="padding:12px 25px; background:#1a1a2e; color:#fff; border:none; border-radius:5px; cursor:pointer; font-weight:bold; font-family:'Poppins';">➕ Create Admin Account</button>
</form>

<div style="background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.05); border-radius:10px; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse;">
        <thead style="background:#1a1a2e; color:#fff;">
            <tr>
                <th style="padding:15px; text-align:left;">ID</th>
                <th style="padding:15px; text-align:left;">Username</th>
                <th style="padding:15px; text-align:left;">Assigned Hotel</th>
                <th style="padding:15px; text-align:left;">Created At</th>
                <th style="padding:15px; text-align:left;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($admins->num_rows > 0): ?>
                <?php while($row = $admins->fetch_assoc()): ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:15px; color:#666;">#<?= $row['id'] ?></td>
                    <td style="padding:15px; font-weight:600; color:#1a1a2e;">@<?= htmlspecialchars($row['username']) ?></td>
                    <td style="padding:15px;">
                        <span style="background:#fff3cd; color:#856404; padding:4px 8px; border-radius:4px; font-weight:500;">
                            <?= htmlspecialchars($row['hotel_name']) ?>
                        </span>
                    </td>
                    <td style="padding:15px; color:#666; font-size:0.9rem;"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                    <td style="padding:15px;">
                        <a href="home.php?page=manage_admins&delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this hotel admin?')" style="color:#ff4757; text-decoration:none; font-weight:600; font-size:0.9rem;">🗑️ Revoke Access</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="padding:20px; text-align:center; color:#999;">No hotel admins created yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
