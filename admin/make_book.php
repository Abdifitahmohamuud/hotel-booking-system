<?php
require_once '../config/db.php';

$message  = "";
$msg_type = "";

// --- 1. CREATE BOOKING (Add) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_booking_btn'])) {
    $guest_name = $conn->real_escape_string($_POST['guest_name']);
    $room_id    = intval($_POST['room_id']);
    $checkin    = $_POST['checkin'];
    $checkout   = $_POST['checkout'];

    if (empty($guest_name) || empty($room_id)) {
        $message = "Fadlan buuxi meelaha bannaan!"; $msg_type = "error";
    } else {
        $hotel_id = (int)$_SESSION['hotel_id'];
        $sql = "INSERT INTO bookings (guest_name, room_id, hotel_id, check_in, check_out, status) 
                VALUES ('$guest_name', '$room_id', $hotel_id, '$checkin', '$checkout', 'active')";
        
        if ($conn->query($sql)) {
            $conn->query("UPDATE rooms SET status = 'booked' WHERE id = $room_id");
            $message = "Booking-ka si guul leh ayaa loo diiwaangeliyey!"; $msg_type = "success";
        } else {
            $message = "Khalad database: " . $conn->error; $msg_type = "error";
        }
    }
}

// --- 2. UPDATE BOOKING (Isla file-ka dhexdiisa) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_booking_btn'])) {
    $id         = intval($_POST['booking_id']);
    $guest_name = $conn->real_escape_string($_POST['guest_name']);
    $checkin    = $_POST['checkin'];
    $checkout   = $_POST['checkout'];

    $hotel_id = (int)$_SESSION['hotel_id'];
    $sql = "UPDATE bookings SET guest_name='$guest_name', check_in='$checkin', check_out='$checkout' WHERE id=$id AND hotel_id=$hotel_id";
    if ($conn->query($sql)) {
        echo "<script>alert('Booking-ka waa la cusboonaysiiyey!'); window.location='home.php?page=make_book';</script>";
        exit();
    }
}

// --- 3. DELETE BOOKING (Isla file-ka dhexdiisa) ---
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    
    // Ka hor intaan la tirtirin, qolka ka dhig mid bannaan (Available)
    $hotel_id = (int)$_SESSION['hotel_id'];
    $res = $conn->query("SELECT room_id FROM bookings WHERE id = $id AND hotel_id=$hotel_id");
    if($res->num_rows > 0){
        $b_data = $res->fetch_assoc();
        $r_id = $b_data['room_id'];
        $conn->query("UPDATE rooms SET status = 'available' WHERE id = $r_id AND hotel_id=$hotel_id");
    }

    $conn->query("DELETE FROM bookings WHERE id=$id AND hotel_id=$hotel_id");
    echo "<script>window.location='home.php?page=make_book';</script>";
    exit();
}

// --- 4. READ DATA ---
$hotel_id = (int)$_SESSION['hotel_id'];
$available_rooms = $conn->query("SELECT * FROM rooms WHERE status = 'available' AND hotel_id=$hotel_id");
$bookings = $conn->query("SELECT b.*, r.room_no FROM bookings b JOIN rooms r ON b.room_id = r.id WHERE b.hotel_id=$hotel_id ORDER BY b.id DESC");
?>

<style>
    /* Isla Style-kaagii ayaan u isticmaalay */
    .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .alert-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .add-card { background: #fff; border: 1px solid #eee; padding: 25px 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.04); margin-bottom: 30px; }
    .add-form { display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; }
    .fg { flex: 1; min-width: 150px; }
    .fg label { display: block; margin-bottom: 7px; font-weight: 600; color: #2d3436; font-size: 0.85rem; }
    .fc { width: 100%; padding: 11px 14px; border: 1.5px solid #dfe6e9; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box; }
    .btn-add { background: #2d3436; color: white; border: none; padding: 12px 22px; border-radius: 8px; cursor: pointer; font-weight: 700; height: 44px; }
    
    .users-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.04); }
    .users-table th { background: #2d3436; color: white; padding: 14px 15px; text-align: left; }
    .users-table td { padding: 13px 15px; border-bottom: 1px solid #f0f0f0; color: #636e72; }
    
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
    .modal-box { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
</style>

<div class="add-card">
    <h3 style="margin:0 0 18px; color:#2d3436;">🏨 Room Bookings Management</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msg_type ?>">
            <?= $msg_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="add-form">
            <div class="fg">
                <label>Guest Name</label>
                <input type="text" name="guest_name" class="fc" placeholder="Guest name" required>
            </div>
            <div class="fg">
                <label>Room</label>
                <select name="room_id" class="fc" required>
                    <option value="">-- Select --</option>
                    <?php while($r = $available_rooms->fetch_assoc()): ?>
                        <option value="<?= $r['id'] ?>">Room <?= $r['room_no'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="fg">
                <label>Check-In</label>
                <input type="date" name="checkin" class="fc" required>
            </div>
            <div class="fg">
                <label>Check-Out</label>
                <input type="date" name="checkout" class="fc" required>
            </div>
            <button type="submit" name="create_booking_btn" class="btn-add">🚀 BOOK</button>
        </div>
    </form>
</div>

<table class="users-table">
    <thead>
        <tr>
            <th>Guest Name</th>
            <th>Room</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($b = $bookings->fetch_assoc()): ?>
        <tr>
            <td style="font-weight:600;"><?= htmlspecialchars($b['guest_name']) ?></td>
            <td>Room <?= $b['room_no'] ?></td>
            <td><?= $b['check_in'] ?></td>
            <td><?= $b['check_out'] ?></td>
            <td style="display:flex; gap:6px;">
                <button onclick='openEditModal(<?= json_encode($b) ?>)' class="btn-add" style="background:#e1f5fe; color:#0984e3; height:auto; padding:5px 10px;">✏️ Edit</button>
                <a href="home.php?page=make_book&delete_id=<?= $b['id'] ?>" onclick="return confirm('Ma hubtaa?')" class="btn-add" style="background:#fce4ec; color:#d63031; height:auto; padding:5px 10px; text-decoration:none;">🗑️ Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <h3 style="margin-top:0;">✏️ Update Booking</h3>
        <form method="POST">
            <input type="hidden" name="booking_id" id="edit_id">
            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:7px; font-weight:600;">Guest Name</label>
                <input type="text" name="guest_name" id="edit_name" class="fc" required>
            </div>
            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:7px; font-weight:600;">Check-In</label>
                <input type="date" name="checkin" id="edit_checkin" class="fc" required>
            </div>
            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:7px; font-weight:600;">Check-Out</label>
                <input type="date" name="checkout" id="edit_checkout" class="fc" required>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                <button type="button" onclick="closeModal()" style="padding:10px 15px; background:#eee; border:none; border-radius:8px; cursor:pointer;">Cancel</button>
                <button type="submit" name="update_booking_btn" style="padding:10px 15px; background:#2d3436; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:700;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(booking) {
    document.getElementById('edit_id').value = booking.id;
    document.getElementById('edit_name').value = booking.guest_name;
    document.getElementById('edit_checkin').value = booking.check_in;
    document.getElementById('edit_checkout').value = booking.check_out;
    document.getElementById('editModal').style.display = 'flex';
}

function closeModal() { document.getElementById('editModal').style.display = 'none'; }
window.onclick = e => { if (e.target === document.getElementById('editModal')) closeModal(); }
</script>