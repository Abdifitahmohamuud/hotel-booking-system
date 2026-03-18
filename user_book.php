<?php
require_once './config/db.php';

if (isset($_POST['send_request'])) {
    $room_id = intval($_POST['room_id']);
    $name = $conn->real_escape_string($_POST['guest_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $in = $_POST['check_in'];
    $out = $_POST['check_out'];

    $sql = "INSERT INTO booking_requests (room_id, guest_name, phone, check_in, check_out) 
            VALUES ($room_id, '$name', '$phone', '$in', '$out')";
    
    if ($conn->query($sql)) {
        echo "<script>alert('Codsigaaga waa la diray!'); window.location='user_book.php';</script>";
    }
}

// Waxaan hubinaa inaan soo xulano dhamaan fields-ka oo uu ku jiro room_image
$rooms = $conn->query("SELECT * FROM rooms WHERE status = 'available'");

/* FUNCTION: Description based on type */
function getRoomDesc($type){
    switch($type){
        case "Single Room":
            return "Perfect for solo travelers. Cozy space with modern amenities.";
        case "Deluxe Suite":
            return "Spacious luxury suite with premium comfort and elegant design.";
        case "Presidential Suite":
            return "Top-tier suite offering ultimate luxury, privacy and VIP experience.";
        default:
            return "Comfortable room with modern facilities.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Room | Grand Horizon</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
/* Style-kaagii ismbeddelin */
body{font-family:'Poppins',sans-serif;margin:0;background:#f5f5f5;}
.page-header{
height:40vh;
background:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
display:flex;align-items:center;justify-content:center;
color:white;position:relative;
}
.page-header::after{
content:"";position:absolute;width:100%;height:100%;
background:rgba(0,0,0,0.5);
}
.page-header h1{
position:relative;font-family:'Playfair Display',serif;font-size:3rem;
}
.container{padding:80px 8%;}
.rooms-grid{
display:flex;flex-wrap:wrap;gap:40px;justify-content:center;
}
.room-card{
background:white;width:320px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
position:relative;border-radius:6px;
overflow:hidden;
}
.room-card img{
width:100%;height:220px;object-fit:cover;
}
.price{
position:absolute;top:190px;left:50%;
transform:translateX(-50%);
background:#6fbf4b;color:white;
padding:8px 20px;border-radius:30px;
font-weight:bold;
}
.room-content{
padding:25px;text-align:center;
}
.room-content h4{
font-family:'Playfair Display',serif;margin-bottom:10px;
}
.booking-form{
margin-top:80px;
background:white;padding:40px;
max-width:600px;margin-left:auto;margin-right:auto;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}
.booking-form input,
.booking-form select{
width:100%;padding:12px;margin:12px 0;border:1px solid #ddd;
}
.booking-form button{
width:100%;padding:12px;
background:#c9a227;border:none;color:white;
font-weight:500;cursor:pointer;
}
.booking-form button:hover{background:#b8911f;}
</style>
</head>

<body>

<?php include 'includes/nav.php'; ?>

<div class="page-header">
<h1>Choose Your Room</h1>
</div>

<div class="container">

<div class="rooms-grid">

<?php 
$rooms->data_seek(0);
while($r = $rooms->fetch_assoc()): 
    // LOGIC: Sawirka looga soo saarayo Database-ka (BLOB to Base64)
    if(!empty($r['room_image'])){
        $imageData = base64_encode($r['room_image']);
        $imageSrc = 'data:image/jpeg;base64,' . $imageData;
    } else {
        // Haddii qolka uusan sawir lahayn, mid default ah sii
        $imageSrc = "https://via.placeholder.com/320x220?text=No+Image";
    }
    
    $desc = getRoomDesc($r['type']);
?>

<div class="room-card">
    <img src="<?= $imageSrc ?>">
    <div class="price">$<?= $r['price'] ?></div>
    <div class="room-content">
        <h4><?= $r['type'] ?> (Room <?= $r['room_no'] ?>)</h4>
        <p><?= $desc ?></p>
    </div>
</div>

<?php endwhile; ?>

</div>

<div class="booking-form">
<h3 style="font-family:'Playfair Display',serif;">Request Booking</h3>

<form method="POST">
<select name="room_id" required>
<option value="">Select Room</option>
<?php 
$rooms->data_seek(0);
while($r = $rooms->fetch_assoc()): ?>
<option value="<?= $r['id'] ?>">
<?= $r['type'] ?> - Room <?= $r['room_no'] ?> - $<?= $r['price'] ?>
</option>
<?php endwhile; ?>
</select>

<input type="text" name="guest_name" placeholder="Your Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<input type="date" name="check_in" required>
<input type="date" name="check_out" required>

<button type="submit" name="send_request">
SEND BOOKING REQUEST
</button>
</form>
</div>

</div>

</body>
</html>