<?php
require_once './config/db.php';
session_start();

// 1. Diiwaangelinta Booking-ka (PHP Logic)
if (isset($_POST['send_request'])) {
    $room_id = intval($_POST['room_id']);
    $h_id = intval($_POST['hotel_id']);
    $name = $conn->real_escape_string($_POST['guest_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $in = $_POST['check_in'];
    $out = $_POST['check_out'];

    $sql = "INSERT INTO booking_requests (room_id, hotel_id, guest_name, phone, check_in, check_out) 
            VALUES ($room_id, $h_id, '$name', '$phone', '$in', '$out')";
    
    if ($conn->query($sql)) {
        echo "<script>alert('Codsigaaga waa la diray!'); window.location='user_book.php?hotel_id=$h_id';</script>";
    } else {
        echo "Khalad: " . $conn->error;
    }
}

// Soo saar qolalka banaan (Available) - WITH FILTERS
$hotel_id = isset($_GET['hotel_id']) ? (int)$_GET['hotel_id'] : 0;
if ($hotel_id == 0) {
    echo "<script>alert('Fadlan marka hore dooro Hotel-ka!'); window.location='home.php';</script>";
    exit();
}

$type_filter = isset($_GET['type']) ? $conn->real_escape_string($_GET['type']) : '';
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 0;

$where = "status = 'available' AND hotel_id = $hotel_id";
if ($type_filter) $where .= " AND type = '$type_filter'";
if ($max_price > 0) $where .= " AND price <= $max_price";

$rooms = $conn->query("SELECT * FROM rooms WHERE $where");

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Room | Grand Horizon</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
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
            position:relative;font-family:'Playfair Display',serif;font-size:3rem;z-index: 1;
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
            border-radius: 10px;
        }
        .booking-form input,
        .booking-form select{
            width:100%;padding:12px;margin:12px 0;border:1px solid #ddd;
            border-radius: 5px; box-sizing: border-box;
        }
        .btn-book{
            width:100%;padding:14px;
            background:#c9a227;border:none;color:white;
            font-weight:bold;cursor:pointer;transition: 0.3s;
            border-radius: 5px;
        }
        .btn-book:hover{background:#b8911f;}
        .btn-locked{
            background:#636e72 !important;
            cursor: not-allowed;
        }
    </style>
</head>

<body>

<?php include 'includes/nav.php'; ?>

<div class="page-header">
    <h1>Choose Your Room</h1>
</div>

<div class="container">

    <!-- FILTER FORM -->
    <form method="GET" action="user_book.php" style="background:white; padding:20px; border-radius:10px; margin:-110px auto 40px; max-width:800px; position:relative; z-index:10; display:flex; gap:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1);">
        <input type="hidden" name="hotel_id" value="<?= $hotel_id ?>">
        <select name="type" style="flex:1; padding:12px; border:1px solid #ddd; border-radius:5px;">
            <option value="">All Room Types</option>
            <option value="Single Room" <?= $type_filter=='Single Room'?'selected':'' ?>>Single Room</option>
            <option value="Deluxe Suite" <?= $type_filter=='Deluxe Suite'?'selected':'' ?>>Deluxe Suite</option>
            <option value="Presidential Suite" <?= $type_filter=='Presidential Suite'?'selected':'' ?>>Presidential Suite</option>
        </select>
        <input type="number" name="max_price" value="<?= $max_price > 0 ? $max_price : '' ?>" placeholder="Max Price ($)" style="flex:1; padding:12px; border:1px solid #ddd; border-radius:5px;">
        <button type="submit" style="background:#c9a227; color:white; border:none; padding:12px 25px; border-radius:5px; cursor:pointer; font-weight:bold;">FILTER ROOMS</button>
    </form>

    <div class="rooms-grid">
    <?php 
    $rooms->data_seek(0);
    while($r = $rooms->fetch_assoc()): 
        if(!empty($r['room_image'])){
            $imageData = base64_encode($r['room_image']);
            $imageSrc = 'data:image/jpeg;base64,' . $imageData;
        } else {
            $imageSrc = "https://via.placeholder.com/320x220?text=No+Image";
        }
        $desc = getRoomDesc($r['type']);
    ?>
        <div class="room-card">
            <img src="<?= $imageSrc ?>">
            <div class="price">$<?= $r['price'] ?></div>
            <div class="room-content">
                <h4><?= $r['type'] ?> (No. <?= $r['room_no'] ?>)</h4>
                <p style="font-size: 0.9rem; color: #666;"><?= $desc ?></p>
            </div>
        </div>
    <?php endwhile; ?>
    </div>

    <div class="booking-form" id="booking">
        <h3 style="font-family:'Playfair Display',serif; text-align: center; color: #2d3436;">Request Booking</h3>
        
        <form id="bookForm" method="POST" onsubmit="return checkAuth()">
            <input type="hidden" name="hotel_id" value="<?= $hotel_id ?>">
            <label style="font-size: 0.85rem; color: #636e72;">Select Room</label>
            <select name="room_id" required>
                <option value="">-- Choose a Room --</option>
                <?php 
                $rooms->data_seek(0);
                while($r = $rooms->fetch_assoc()): ?>
                <option value="<?= $r['id'] ?>">
                    <?= $r['type'] ?> (Room <?= $r['room_no'] ?>) - $<?= $r['price'] ?>
                </option>
                <?php endwhile; ?>
            </select>

            <input type="text" name="guest_name" id="guestName" placeholder="Your Full Name" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            
            <div style="display: flex; gap: 10px;">
                <div style="flex: 1;">
                    <label style="font-size: 0.85rem; color: #636e72;">Check-in</label>
                    <input type="date" name="check_in" required>
                </div>
                <div style="flex: 1;">
                    <label style="font-size: 0.85rem; color: #636e72;">Check-out</label>
                    <input type="date" name="check_out" required>
                </div>
            </div>

            <button type="submit" name="send_request" id="submitBtn" class="btn-book">
                SEND BOOKING REQUEST
            </button>
        </form>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sessionData = localStorage.getItem("user_session");
        const submitBtn = document.getElementById("submitBtn");
        const guestInput = document.getElementById("guestName");

        if (sessionData) {
            const user = JSON.parse(sessionData);
            if (user.isLoggedIn) {
                // Haddii uu qofku login yahay, soo qaado qaybta hore ee email-ka sidii magac ahaan
                guestInput.value = user.email.split('@')[0].toUpperCase();
                submitBtn.innerHTML = "SEND BOOKING REQUEST";
                submitBtn.classList.remove("btn-locked");
            }
        } else {
            // Haddii uusan login ahayn, u sheeg inuu login sameeyo
            submitBtn.innerHTML = "LOGIN TO BOOK A ROOM";
            submitBtn.style.background = "#636e72";
        }
    });

    function checkAuth() {
        const sessionData = localStorage.getItem("user_session");
        
        if (!sessionData) {
            alert("Fadlan marka hore gal (Login) si aad u xajisato qol!");
            window.location.href = "login.php";
            return false;
        }

        const user = JSON.parse(sessionData);
        if (!user.isLoggedIn) {
            alert("Fadlan Login sameey!");
            window.location.href = "login.php";
            return false;
        }

        return true; // U ogolow inuu submit dhaho hadii uu login yahay
    }
</script>

</body>
</html>