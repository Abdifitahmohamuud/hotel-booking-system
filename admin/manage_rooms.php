<?php
require_once '../config/db.php';

// --- 1. UPDATE LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update') {
    $id = intval($_POST['id']);
    $room_no = $conn->real_escape_string($_POST['room_no']);
    $type = $conn->real_escape_string($_POST['type']);
    $price = $conn->real_escape_string($_POST['price']);
    $status = $conn->real_escape_string($_POST['status']);

    $update_sql = "UPDATE rooms SET room_no='$room_no', type='$type', price='$price', status='$status' WHERE id=$id";
    if ($conn->query($update_sql)) {
        echo "<script>alert('Xogta qolka waa la cusboonaysiiyey!'); window.location='manage_rooms.php';</script>";
    }
}

// --- 2. DELETE LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = intval($_POST['id']);
    $conn->query("DELETE FROM rooms WHERE id=$id");
    header("Location: manage_rooms.php");
}

$res = $conn->query("SELECT * FROM rooms ORDER BY id DESC");
?>

<div style="padding: 20px; font-family: sans-serif;">
    <h2>Manage Hotel Rooms</h2>
    <table style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <thead style="background: #2d3436; color: white;">
            <tr>
                <th style="padding: 12px; text-align: left;">Room No</th>
                <th style="padding: 12px; text-align: left;">Type</th>
                <th style="padding: 12px; text-align: left;">Price</th>
                <th style="padding: 12px; text-align: left;">Status</th>
                <th style="padding: 12px; text-align: left;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $res->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;"><?=$row['room_no']?></td>
                <td style="padding: 12px;"><?=$row['type']?></td>
                <td style="padding: 12px;">$<?=number_format($row['price'], 2)?></td>
                <td style="padding: 12px;"><?=htmlspecialchars($row['status'])?></td>
                <td style="padding: 12px;">
                    <button onclick='openEditModal(<?= json_encode($row) ?>)' style="background: #0984e3; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Edit</button>
                    
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Hubtaa?')">
                        <input type="hidden" name="id" value="<?=$row['id']?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" style="background: #d63031; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 30px; border-radius: 10px; width: 400px; position: relative;">
        <h3 style="margin-top: 0;">Update Room Xogtiisa</h3>
        <form method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            
            <label>Room Number</label>
            <input type="text" name="room_no" id="edit_room_no" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd;">
            
            <label>Room Type</label>
            <select name="type" id="edit_type" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd;">
                <option>Single Room</option>
                <option>Deluxe Suite</option>
                <option>Presidential Suite</option>
            </select>

            <label>Price per Night ($)</label>
            <input type="number" name="price" id="edit_price" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd;">

            <label>Status</label>
            <select name="status" id="edit_status" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd;">
                <option value="available">Available</option>
                <option value="booked">Booked</option>
            </select>

            <div style="margin-top: 20px; text-align: right;">
                <button type="button" onclick="closeModal()" style="padding: 10px; background: #ccc; border: none; cursor: pointer;">Cancel</button>
                <button type="submit" style="padding: 10px; background: #2d3436; color: white; border: none; cursor: pointer;">Update Room</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(room) {
    document.getElementById('edit_id').value = room.id;
    document.getElementById('edit_room_no').value = room.room_no;
    document.getElementById('edit_type').value = room.type;
    document.getElementById('edit_price').value = room.price;
    document.getElementById('edit_status').value = room.status;
    
    document.getElementById('editModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>