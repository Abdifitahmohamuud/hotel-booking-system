<?php
require_once './config/db.php';
session_start();

$user_email = "";
// For simplicity, we assume the user's email is passed via JS or session.
// In this basic system, user auth is handled via localStorage in JS, but let's check if there's a way.
// We will use a GET/POST parameter or a simple form to "login" and view bookings for an email.

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_booking_id'])) {
    $b_id = intval($_POST['cancel_booking_id']);
    
    // Check if it exists and is active
    $q = $conn->query("SELECT * FROM bookings WHERE id = $b_id AND status = 'active'");
    if ($q->num_rows > 0) {
        $booking = $q->fetch_assoc();
        $room_id = $booking['room_id'];
        
        // 1. Mark as cancelled
        $conn->query("UPDATE bookings SET status = 'cancelled' WHERE id = $b_id");
        
        // 2. Free the room
        $conn->query("UPDATE rooms SET status = 'available' WHERE id = $room_id");
        
        // 3. Handle Refund if a payment exists
        $fin = $conn->query("SELECT id FROM finance WHERE booking_id = $b_id");
        if ($fin->num_rows > 0) {
            $conn->query("UPDATE finance SET refund_status = 'requested' WHERE booking_id = $b_id");
            echo "<script>alert('Booking-ka waa la cancel-gareeyay. Lacag celinta (Refund) waa la codsaday.'); window.location='my_bookings.php';</script>";
        } else {
            echo "<script>alert('Booking-ka waa la cancel-gareeyay si guul leh.'); window.location='my_bookings.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | Grand Horizon</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Poppins',sans-serif; background:#f5f5f5; margin:0; }
        .page-header {
            height:30vh;
            background:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            display:flex; align-items:center; justify-content:center;
            color:white; position:relative;
        }
        .page-header::after { content:""; position:absolute; width:100%; height:100%; background:rgba(0,0,0,0.5); }
        .page-header h1 { position:relative; font-family:'Playfair Display',serif; font-size:3rem; z-index: 1; }
        .container { padding:50px 8%; max-width: 1000px; margin: 0 auto; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .booking-item { border: 1px solid #eee; padding: 20px; border-radius: 8px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; }
        .booking-item h4 { margin: 0 0 5px; color: #2d3436; }
        .booking-item p { margin: 0; color: #636e72; font-size: 0.9rem; }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .status-active { background: #e1f5fe; color: #01579b; }
        .status-completed { background: #e8f5e9; color: #2e7d32; }
        .status-cancelled { background: #fce4ec; color: #c2185b; }
        .btn-cancel { background: #d63031; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 0.85rem; }
        .btn-cancel:hover { background: #c0392b; }
        input[type="text"] { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button[type="button"] { background: #c9a227; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
    </style>
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="page-header">
    <h1>My Bookings</h1>
</div>

<div class="container">
    <div class="card" id="loginCard">
        <h3 style="margin-top:0;">View Your Bookings</h3>
        <p style="color:#666;">Enter your Guest Name to find your bookings.</p>
        <input type="text" id="guestNameInput" placeholder="Enter your full name">
        <button type="button" onclick="loadBookings()">Find Bookings</button>
    </div>

    <div id="bookingsList" style="display:none;">
        <h3>Your Booking History</h3>
        <div id="bookingsContainer"></div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sessionData = localStorage.getItem("user_session");
        if (sessionData) {
            const user = JSON.parse(sessionData);
            if (user.isLoggedIn) {
                document.getElementById('guestNameInput').value = user.email.split('@')[0].toUpperCase();
                loadBookings();
            }
        }
    });

    function loadBookings() {
        const guestName = document.getElementById('guestNameInput').value;
        if (!guestName) { alert('Fadlan geli magacaaga!'); return; }

        fetch('api_get_bookings.php?name=' + encodeURIComponent(guestName))
            .then(response => response.json())
            .then(data => {
                document.getElementById('bookingsList').style.display = 'block';
                const container = document.getElementById('bookingsContainer');
                container.innerHTML = '';

                if (data.length === 0) {
                    container.innerHTML = '<p>No bookings found for this name.</p>';
                    return;
                }

                data.forEach(b => {
                    let statusClass = 'status-' + b.status;
                    let cancelButton = '';
                    
                    if (b.status === 'active') {
                        cancelButton = `
                            <form method="POST" onsubmit="return confirm('Ma hubtaa inaad cancel gareyso booking-kan?');">
                                <input type="hidden" name="cancel_booking_id" value="${b.id}">
                                <button type="submit" class="btn-cancel">Cancel Booking</button>
                            </form>
                        `;
                    }

                    container.innerHTML += `
                        <div class="booking-item">
                            <div>
                                <h4>Hotel: ${b.hotel_name} | Room: ${b.room_no} (${b.type})</h4>
                                <p>Check-in: ${b.check_in} | Check-out: ${b.check_out}</p>
                                <p style="margin-top:5px;"><span class="status-badge ${statusClass}">${b.status.toUpperCase()}</span></p>
                            </div>
                            <div>
                                ${cancelButton}
                            </div>
                        </div>
                    `;
                });
            })
            .catch(error => console.error('Error:', error));
    }
</script>

</body>
</html>
