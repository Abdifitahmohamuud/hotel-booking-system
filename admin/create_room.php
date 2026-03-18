<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_no = $conn->real_escape_string($_POST['room_no']);
    $type    = $conn->real_escape_string($_POST['type']);
    $price   = $conn->real_escape_string($_POST['price']);
    
    // Hubi haddii sawir la soo doortay
    if (!empty($_FILES["room_image"]["name"])) {
        // Akhri sawirka oo u beddel xog binary ah
        $image_file = $_FILES["room_image"]["tmp_name"];
        $image_data = addslashes(file_get_contents($image_file));

        // Ku kaydi database-ka
        $sql = "INSERT INTO rooms (room_no, type, price, room_image) 
                VALUES ('$room_no', '$type', '$price', '$image_data')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Qolka iyo sawirka BLOB-ka ah waa la kaydiyay!');</script>";
        } else {
            echo "<div style='color:red;'>Khalad SQL: " . $conn->error . "</div>";
        }
    } else {
        echo "<script>alert('Fadlan soo dooro sawir!');</script>";
    }
}
?>

<div style="max-width: 500px; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); font-family: 'Segoe UI', sans-serif;">
    <h3 style="margin-top: 0; color: #2d3436; border-bottom: 2px solid #f4f7f6; padding-bottom: 10px;">Add Room (BLOB Storage)</h3>
    
    <form action="" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 8px; font-weight: 600;">Room Number</label>
            <input type="text" name="room_no" required style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 8px; font-weight: 600;">Room Type</label>
            <select name="type" required style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 6px;">
                <option value="Single Room">Single Room</option>
                <option value="Deluxe Suite">Deluxe Suite</option>
                <option value="Presidential Suite">Presidential Suite</option>
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 8px; font-weight: 600;">Price ($)</label>
            <input type="number" name="price" required style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom: 8px; font-weight: 600;">Select Image (BLOB)</label>
            <input type="file" name="room_image" accept="image/*" required style="width: 100%; padding: 10px;">
        </div>
        
        <button type="submit" style="width: 100%; background: #0984e3; color: white; border: none; padding: 14px; border-radius: 6px; cursor: pointer; font-weight: bold;">
            SAVE TO DATABASE
        </button>
    </form>
</div>