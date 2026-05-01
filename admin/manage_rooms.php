<?php
require_once '../config/db.php';

// --- 1. UPDATE ROOM LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_room_btn'])) {
    $id = intval($_POST['room_id']);
    $hotel_id = (int)$_SESSION['hotel_id'];
    $room_no = $conn->real_escape_string($_POST['room_no']);
    $type = $conn->real_escape_string($_POST['type']);
    $price = $conn->real_escape_string($_POST['price']);
    $status = $conn->real_escape_string($_POST['status']);

    $update_sql = "UPDATE rooms SET room_no='$room_no', type='$type', price='$price', status='$status' WHERE id=$id AND hotel_id=$hotel_id";
    if ($conn->query($update_sql)) {
        echo "<script>alert('Qolka waa la cusboonaysiiyey!'); window.location='home.php?page=manage_rooms';</script>";
        exit();
    }
}

// --- 2. DELETE ROOM LOGIC ---
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $hotel_id = (int)$_SESSION['hotel_id'];
    if ($conn->query("DELETE FROM rooms WHERE id=$id AND hotel_id=$hotel_id")) {
        echo "<script>window.location='home.php?page=manage_rooms';</script>";
        exit();
    }
}

// --- 3. READ DATA ---
$hotel_id = (int)$_SESSION['hotel_id'];
$res = $conn->query("SELECT * FROM rooms WHERE hotel_id=$hotel_id ORDER BY id DESC");
?>

<style>
.manage-card { background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.04); margin-bottom: 20px; }
.users-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; }
.users-table th { background: #2d3436; color: white; padding: 14px; text-align: left; }
.users-table td { padding: 12px; border-bottom: 1px solid #f0f0f0; color: #636e72; }

.room-img-sm { width: 50px; height: 40px; object-fit: cover; border-radius: 5px; border: 1px solid #eee; }

.status-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: capitalize; }
.badge-available { background: #d4edda; color: #155724; }
.badge-booked { background: #fff3cd; color: #856404; }
.badge-occupied { background: #f8d7da; color: #721c24; }

.btn-icon { padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; border: none; cursor: pointer; text-decoration: none; display: inline-block; }

.modal-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

.modal-box { background: white; padding: 30px; border-radius: 15px; width: 450px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }

.fg { margin-bottom: 15px; }
.fg label { display: block; margin-bottom: 7px; font-weight: 600; color: #2d3436; font-size: 0.85rem; }
.fc { width: 100%; padding: 11px; border: 1.5px solid #dfe6e9; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box; }
</style>

<div class="manage-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin:0;">🏨 Manage Hotel Rooms</h3>
        <a href="home.php?page=create_room" class="btn-icon" style="background:#2d3436; color:white;">+ Add New Room</a>
    </div>

    <table class="users-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Room No</th>
                <th>Type</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $res->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php if($row['room_image']): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($row['room_image']) ?>" class="room-img-sm">
                    <?php else: ?>
                        <div style="width:50px;height:40px;background:#eee;border-radius:5px;"></div>
                    <?php endif; ?>
                </td>
                <td style="font-weight:700;">#<?= $row['room_no'] ?></td>
                <td><?= $row['type'] ?></td>
                <td style="color:#27ae60; font-weight:700;">$<?= number_format($row['price'], 2) ?></td>
                <td>
                    <span class="status-badge badge-<?= $row['status'] ?>">
                        <?= $row['status'] ?>
                    </span>
                </td>
                <td style="display:flex; gap:6px;">
                    
                    <!-- ✅ SAFE EDIT BUTTON -->
                    <button 
                        class="btn-icon"
                        style="background:#e1f5fe; color:#0984e3;"
                        onclick="openRoomModal(this)"
                        data-id="<?= $row['id'] ?>"
                        data-room_no="<?= htmlspecialchars($row['room_no']) ?>"
                        data-type="<?= htmlspecialchars($row['type']) ?>"
                        data-price="<?= $row['price'] ?>"
                        data-status="<?= $row['status'] ?>">
                        ✏️ Edit
                    </button>

                    <a href="home.php?page=manage_rooms&delete_id=<?= $row['id'] ?>" onclick="return confirm('Ma hubtaa?')" class="btn-icon" style="background:#fce4ec; color:#d63031;">🗑️ Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL -->
<div id="roomEditModal" class="modal-overlay">
    <div class="modal-box">
        <h3 style="margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">✏️ Update Room Details</h3>
        <form method="POST">
            <input type="hidden" name="room_id" id="edit_room_id">
            
            <div class="fg">
                <label>Room Number</label>
                <input type="text" name="room_no" id="edit_room_no" class="fc" required>
            </div>
            
            <div class="fg">
                <label>Room Type</label>
                <select name="type" id="edit_room_type" class="fc">
                    <option value="Single Room">Single Room</option>
                    <option value="Deluxe Suite">Deluxe Suite</option>
                    <option value="Presidential Suite">Presidential Suite</option>
                </select>
            </div>

            <div class="fg">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" id="edit_room_price" class="fc" required>
            </div>

            <div class="fg">
                <label>Status</label>
                <select name="status" id="edit_room_status" class="fc">
                    <option value="available">Available</option>
                    <option value="booked">Booked</option>
                    <option value="occupied">Occupied</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                <button type="button" onclick="closeRoomModal()" style="padding:10px 15px; background:#eee; border:none; border-radius:8px;">Cancel</button>
                <button type="submit" name="update_room_btn" style="padding:10px 15px; background:#2d3436; color:white; border:none; border-radius:8px; font-weight:700;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    window.openRoomModal = function(btn) {
        document.getElementById('edit_room_id').value = btn.dataset.id;
        document.getElementById('edit_room_no').value = btn.dataset.room_no;
        document.getElementById('edit_room_type').value = btn.dataset.type;
        document.getElementById('edit_room_price').value = btn.dataset.price;
        document.getElementById('edit_room_status').value = btn.dataset.status;

        document.getElementById('roomEditModal').style.display = 'flex';
    }

    window.closeRoomModal = function() {
        document.getElementById('roomEditModal').style.display = 'none';
    }

    window.onclick = function(event) {
        let modal = document.getElementById('roomEditModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }

});
</script>