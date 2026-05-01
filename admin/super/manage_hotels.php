<?php
// super/manage_hotels.php
if (!isset($_SESSION['admin_id']) || $_SESSION['is_super'] != 1) exit();
require_once '../../config/db.php';

// Handle Add Hotel
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_hotel'])) {
    $name = $_POST['name'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $commission = !empty($_POST['commission_rate']) ? $_POST['commission_rate'] : 10.00;
    
    $stmt = $conn->prepare("INSERT INTO hotels (name, city, address, commission_rate) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $name, $city, $address, $commission);
    if($stmt->execute()) {
        $msg = "Hotel added successfully!";
    } else {
        $error = "Error adding hotel: " . $conn->error;
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM hotels WHERE id = $id");
    echo "<script>window.location='home.php?page=manage_hotels';</script>";
    exit();
}

$hotels = $conn->query("SELECT * FROM hotels ORDER BY created_at DESC");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2>🏢 Manage Hotels</h2>
</div>

<?php if(isset($msg)) echo "<div style='color:green; background:#e6ffe6; padding:10px; border-radius:5px; margin-bottom:15px;'>✅ $msg</div>"; ?>
<?php if(isset($error)) echo "<div style='color:red; background:#ffe6e6; padding:10px; border-radius:5px; margin-bottom:15px;'>❌ $error</div>"; ?>

<form method="POST" action="home.php?page=manage_hotels" style="background:#fff; padding:20px; border-radius:10px; margin-bottom:30px; box-shadow:0 5px 15px rgba(0,0,0,0.05); border:1px solid #eee;">
    <h3 style="margin-top:0; margin-bottom:15px; color:#1a1a2e;">Add New Hotel to System</h3>
    <div style="display:flex; gap:15px; margin-bottom:15px;">
        <input type="text" name="name" placeholder="Hotel Name (e.g. Jazeera Palace)" required style="flex:1; padding:12px; border:1px solid #ccc; border-radius:5px; font-family:'Poppins';">
        <input type="text" name="city" placeholder="City (e.g. Mogadishu)" required style="flex:1; padding:12px; border:1px solid #ccc; border-radius:5px; font-family:'Poppins';">
    </div>
    <div style="display:flex; gap:15px; margin-bottom:15px;">
        <input type="text" name="address" placeholder="Full Address" required style="flex:2; padding:12px; border:1px solid #ccc; border-radius:5px; font-family:'Poppins';">
        <input type="number" step="0.01" name="commission_rate" placeholder="System Commission % (Default 10)" style="flex:1; padding:12px; border:1px solid #ccc; border-radius:5px; font-family:'Poppins';">
    </div>
    <button type="submit" name="add_hotel" style="padding:12px 25px; background:#1a1a2e; color:#fff; border:none; border-radius:5px; cursor:pointer; font-weight:bold; font-family:'Poppins';">➕ Register Hotel</button>
</form>

<div style="background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.05); border-radius:10px; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse;">
        <thead style="background:#1a1a2e; color:#fff;">
            <tr>
                <th style="padding:15px; text-align:left;">ID</th>
                <th style="padding:15px; text-align:left;">Hotel Name</th>
                <th style="padding:15px; text-align:left;">City</th>
                <th style="padding:15px; text-align:left;">Commission Rate</th>
                <th style="padding:15px; text-align:left;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($hotels->num_rows > 0): ?>
                <?php while($row = $hotels->fetch_assoc()): ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:15px; color:#666;">#<?= $row['id'] ?></td>
                    <td style="padding:15px; font-weight:600; color:#1a1a2e;"><?= htmlspecialchars($row['name']) ?></td>
                    <td style="padding:15px;"><?= htmlspecialchars($row['city']) ?></td>
                    <td style="padding:15px;">
                        <span style="background:#e6f9ff; color:#0066cc; padding:4px 8px; border-radius:4px; font-weight:600;">
                            <?= $row['commission_rate'] ?>%
                        </span>
                    </td>
                    <td style="padding:15px; display:flex; gap:10px;">
                        <a href="home.php?page=view_hotel&hotel_id=<?= $row['id'] ?>" style="color:#00b894; text-decoration:none; font-weight:600; font-size:0.9rem;">👁️ View Full Info</a>
                        <span style="color:#eee;">|</span>
                        <a href="home.php?page=manage_hotels&delete=<?= $row['id'] ?>" onclick="return confirm('⚠️ WARNING: Are you sure? This will delete ALL rooms, bookings, and finances associated with this hotel!')" style="color:#ff4757; text-decoration:none; font-weight:600; font-size:0.9rem;">🗑️ Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="padding:20px; text-align:center; color:#999;">No hotels registered yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
