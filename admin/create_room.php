<?php
require_once '../config/db.php';

$message  = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_no = trim($conn->real_escape_string($_POST['room_no']));
    $type    = $conn->real_escape_string($_POST['type']);
    $price   = floatval($_POST['price']);

    // --- Validation ---
    if (empty($room_no)) {
        $message  = "Fadlan geli Nomborka Qolka!";
        $msg_type = "error";
    } elseif ($price <= 0) {
        $message  = "Qiimaha qolka waa inuu ka weyn yahay 0!";
        $msg_type = "error";
    } elseif (empty($_FILES["room_image"]["name"])) {
        $message  = "Fadlan soo dooro sawir qolka!";
        $msg_type = "error";
    } else {
        // Validate image type
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        if (!in_array($_FILES["room_image"]["type"], $allowed)) {
            $message  = "Nooca sawiirka waa inuu noqdaa: JPG, PNG, GIF, ama WEBP!";
            $msg_type = "error";
        } else {
            // Check duplicate room number
            $hotel_id = (int)$_SESSION['hotel_id'];
            $check = $conn->query("SELECT id FROM rooms WHERE room_no='$room_no' AND hotel_id=$hotel_id");
            if ($check->num_rows > 0) {
                $message  = "Qol leh nambarkan ($room_no) horeba waa jira!";
                $msg_type = "error";
            } else {
                $image_data = $conn->real_escape_string(file_get_contents($_FILES["room_image"]["tmp_name"]));
                $sql = "INSERT INTO rooms (room_no, type, price, room_image, hotel_id) VALUES ('$room_no', '$type', $price, '$image_data', $hotel_id)";
                if ($conn->query($sql) === TRUE) {
                    $message  = "Qolka iyo sawirka si guul leh ayaa loogu kaydiyey!";
                    $msg_type = "success";
                } else {
                    $message  = "Khalad SQL: " . $conn->error;
                    $msg_type = "error";
                }
            }
        }
    }
}
?>

<style>
    .create-form-card {
        max-width: 550px;
        background: #fff;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        border: 1px solid #eee;
    }
    .alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .alert-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .fg { margin-bottom: 18px; }
    .fg label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #2d3436;
        font-size: 0.9rem;
    }
    .fc {
        width: 100%;
        padding: 12px 15px;
        border: 1.5px solid #dfe6e9;
        border-radius: 8px;
        font-size: 0.95rem;
        box-sizing: border-box;
        transition: border-color 0.3s;
    }
    .fc:focus { border-color: #d4af37; outline: none; }
    .fc.err   { border-color: #d63031; }
    .image-preview {
        margin-top: 10px;
        display: none;
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #eee;
    }
    .btn-save {
        width: 100%;
        background: #0984e3;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 700;
        font-size: 1rem;
        margin-top: 5px;
        transition: background 0.3s;
    }
    .btn-save:hover { background: #0773c5; }
</style>

<div class="create-form-card">
    <h3 style="margin-top:0; color:#2d3436; border-bottom: 2px solid #f8f9fa; padding-bottom: 15px;">🏨 Add New Room</h3>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msg_type ?>">
            <?= $msg_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" id="createRoomForm" onsubmit="return validateRoomForm()">

        <div class="fg">
            <label>Room Number <span style="color:#d63031">*</span></label>
            <input type="text" name="room_no" id="room_no" class="fc" placeholder="e.g. 101, 202...">
        </div>

        <div class="fg">
            <label>Room Type <span style="color:#d63031">*</span></label>
            <select name="type" id="room_type" class="fc">
                <option value="Single Room">Single Room</option>
                <option value="Deluxe Suite">Deluxe Suite</option>
                <option value="Presidential Suite">Presidential Suite</option>
            </select>
        </div>

        <div class="fg">
            <label>Price Per Night ($) <span style="color:#d63031">*</span></label>
            <input type="number" name="price" id="room_price" class="fc" placeholder="e.g. 80.00" step="0.01" min="1">
        </div>

        <div class="fg">
            <label>Room Image <span style="color:#d63031">*</span></label>
            <input type="file" name="room_image" id="room_image" class="fc" accept="image/*" onchange="previewImage(this)">
            <img id="imagePreview" class="image-preview" alt="Preview">
        </div>

        <button type="submit" class="btn-save">💾 Save Room to Database</button>
    </form>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function validateRoomForm() {
    let roomNo  = document.getElementById('room_no').value.trim();
    let price   = parseFloat(document.getElementById('room_price').value);
    let image   = document.getElementById('room_image').value;
    let valid   = true;

    document.querySelectorAll('.fc').forEach(el => el.classList.remove('err'));

    if (!roomNo) {
        document.getElementById('room_no').classList.add('err');
        valid = false;
    }
    if (!price || price <= 0) {
        document.getElementById('room_price').classList.add('err');
        valid = false;
    }
    if (!image) {
        document.getElementById('room_image').classList.add('err');
        valid = false;
    }

    if (!valid) alert('Fadlan buuxi dhammaan xogaha si sax ah!');
    return valid;
}
</script>