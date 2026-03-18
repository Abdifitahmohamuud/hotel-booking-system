<?php
require_once '../config/db.php';

$message = "";

// --- 1. CREATE BOOKING (Add) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_booking'])) {
    $guest_name = $conn->real_escape_string($_POST['guest_name']);
    $room_id    = intval($_POST['room_id']);
    $checkin    = $_POST['checkin'];
    $checkout   = $_POST['checkout'];

    // HUBINTA: Ma la haystaa qolkan? (Check if room is already active in bookings)
    $check_sql = "SELECT id FROM bookings WHERE room_id = $room_id AND status = 'active'";
    $check_res = $conn->query($check_sql);

    if ($check_res->num_rows > 0) {
        $message = "❌ Error: This room is already occupied (Exit this room first).";
    } else {
        $sql = "INSERT INTO bookings (guest_name, room_id, check_in, check_out, status) 
                VALUES ('$guest_name', '$room_id', '$checkin', '$checkout', 'active')";
        
        if ($conn->query($sql)) {
            // Qolka status-kiisa ka dhig 'booked' gudaha rooms table
            $conn->query("UPDATE rooms SET status = 'booked' WHERE id = $room_id");
            $message = "✅ Booking confirmed successfully!";
        }
    }
}

// --- 2. UPDATE STATUS (Check-out/Cancel) ---
if (isset($_GET['complete_id'])) {
    $id = intval($_GET['complete_id']);
    $room_id_query = $conn->query("SELECT room_id FROM bookings WHERE id = $id")->fetch_assoc();
    $r_id = $room_id_query['room_id'];

    // Baddel status-ka booking-ka iyo kan qolka
    $conn->query("UPDATE bookings SET status = 'completed' WHERE id = $id");
    $conn->query("UPDATE rooms SET status = 'available' WHERE id = $r_id");
    header("Location: manage_bookings.php");
}

// --- 3. DELETE BOOKING ---
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM bookings WHERE id = $id");
    header("Location: manage_bookings.php");
}

// Soo saar qolalka bannaan oo kaliya (ee Form-ka)
$available_rooms = $conn->query("SELECT * FROM rooms WHERE status = 'available'");

// Soo saar dhamaan booking-yada hadda jira (ee Table-ka)
$all_bookings = $conn->query("SELECT b.*, r.room_no FROM bookings b JOIN rooms r ON b.room_id = r.id ORDER BY b.id DESC");
?>

<div style="font-family: sans-serif; padding: 20px;">
    <h2>Manual Booking CRUD</h2>

    <div style="max-width: 600px; border: 1px solid #ddd; padding: 25px; border-radius: 10px; background: #fff; margin-bottom: 30px;">
        <h3 style="margin-top: 0;">New Booking</h3>
        
        <?php if ($message): ?>
            <div style="padding: 10px; margin-bottom: 15px; border-radius: 5px; background: #f8d7da; color: #721c24;">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <input type="hidden" name="add_booking" value="1">
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom: 5px; font-weight: bold;">Guest Name</label>
                <input type="text" name="guest_name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold;">Check-In</label>
                    <input type="date" name="checkin" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold;">Check-Out</label>
                    <input type="date" name="checkout" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; font-weight: bold;">Assign Room</label>
                <select name="room_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">-- Select Available Room --</option>
                    <?php while ($r = $available_rooms->fetch_assoc()): ?>
                        <option value="<?= $r['id'] ?>">Room <?= $r['room_no'] ?> (<?= $r['type'] ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" style="width: 100%; background: #d4af37; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold;">Confirm Booking</button>
        </form>
    </div>

    <h3>Current Bookings List</h3>
    <table style="width: 100%; border-collapse: collapse; background: white;">
        <thead style="background: #2d3436; color: white;">
            <tr>
                <th style="padding: 12px; text-align: left;">Guest</th>
                <th style="padding: 12px; text-align: left;">Room</th>
                <th style="padding: 12px; text-align: left;">Check-In</th>
                <th style="padding: 12px; text-align: left;">Status</th>
                <th style="padding: 12px; text-align: left;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($b = $all_bookings->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;"><?= $b['guest_name'] ?></td>
                <td style="padding: 12px;">Room <?= $b['room_no'] ?></td>
                <td style="padding: 12px;"><?= $b['check_in'] ?></td>
                <td style="padding: 12px;">
                    <span style="padding: 4px 8px; border-radius: 4px; background: <?= $b['status']=='active' ? '#d4edda':'#eee' ?>;">
                        <?= strtoupper($b['status']) ?>
                    </span>
                </td>
                <td style="padding: 12px;">
                    <?php if ($b['status'] == 'active'): ?>
                        <a href="?complete_id=<?= $b['id'] ?>" style="color: blue; text-decoration: none; margin-right: 10px;">Check-out</a>
                    <?php endif; ?>
                    <a href="?delete_id=<?= $b['id'] ?>" onclick="return confirm('Tirtir?')" style="color: red; text-decoration: none;">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>