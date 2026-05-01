<?php
// super/view_hotel.php
if (!isset($_SESSION['admin_id']) || $_SESSION['is_super'] != 1) exit();
require_once '../../config/db.php';

$hotel_id = isset($_GET['hotel_id']) ? (int)$_GET['hotel_id'] : 0;
if ($hotel_id == 0) { echo "Hotel not found."; exit(); }

// 1. Hotel Details
$hotel = $conn->query("SELECT * FROM hotels WHERE id = $hotel_id")->fetch_assoc();

// 2. Finance Stats
$finance = $conn->query("
    SELECT SUM(amount_paid) as total_rev, SUM(system_fee) as system_cut, SUM(hotel_earnings) as hotel_share, COUNT(id) as total_checkouts 
    FROM finance 
    WHERE hotel_id = $hotel_id AND payment_status = 'paid'
")->fetch_assoc();

// 3. Active Bookings
$active_bookings = $conn->query("
    SELECT b.*, r.room_no, r.type 
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    WHERE b.hotel_id = $hotel_id AND b.status = 'active'
");

// 4. Booking Requests (Approved/Rejected/Pending History)
$requests = $conn->query("
    SELECT r.*, rm.room_no 
    FROM booking_requests r 
    JOIN rooms rm ON r.room_id = rm.id 
    WHERE r.hotel_id = $hotel_id 
    ORDER BY r.id DESC LIMIT 20
");

// 5. Rooms Info
$rooms = $conn->query("SELECT * FROM rooms WHERE hotel_id = $hotel_id ORDER BY room_no ASC");

?>

<div style="margin-bottom:30px;">
    <a href="home.php?page=manage_hotels" style="color:#636e72; text-decoration:none; font-size:0.9rem;">← Back to Hotels</a>
    <h2 style="margin:10px 0;">🏨 Detailed Report: <?= htmlspecialchars($hotel['name']) ?></h2>
    <p style="color:#636e72;">📍 <?= htmlspecialchars($hotel['address']) ?>, <?= htmlspecialchars($hotel['city']) ?></p>
</div>

<!-- TOP STATS -->
<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:15px; margin-bottom:30px;">
    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); text-align:center;">
        <span style="font-size:0.75rem; color:#636e72; font-weight:bold; text-transform:uppercase;">Gross Revenue</span>
        <h3 style="margin:10px 0 0 0; color:#2ecc71;">$<?= number_format($finance['total_rev'] ?? 0, 2) ?></h3>
    </div>
    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); text-align:center;">
        <span style="font-size:0.75rem; color:#636e72; font-weight:bold; text-transform:uppercase;">System Fee (<?= $hotel['commission_rate'] ?>%)</span>
        <h3 style="margin:10px 0 0 0; color:#d4af37;">$<?= number_format($finance['system_cut'] ?? 0, 2) ?></h3>
    </div>
    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); text-align:center;">
        <span style="font-size:0.75rem; color:#636e72; font-weight:bold; text-transform:uppercase;">Hotel Share</span>
        <h3 style="margin:10px 0 0 0; color:#0984e3;">$<?= number_format($finance['hotel_share'] ?? 0, 2) ?></h3>
    </div>
    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); text-align:center;">
        <span style="font-size:0.75rem; color:#636e72; font-weight:bold; text-transform:uppercase;">Checkouts</span>
        <h3 style="margin:10px 0 0 0; color:#2d3436;"><?= $finance['total_checkouts'] ?? 0 ?></h3>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">

    <!-- ROOMS -->
    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
        <h4 style="margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">🛏️ Rooms & Pricing</h4>
        <table style="width:100%; border-collapse:collapse; font-size:0.85rem;">
            <thead>
                <tr style="text-align:left; color:#636e72;">
                    <th style="padding:10px;">Room</th>
                    <th style="padding:10px;">Type</th>
                    <th style="padding:10px;">Price</th>
                    <th style="padding:10px;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($rm = $rooms->fetch_assoc()): ?>
                <tr style="border-bottom:1px solid #f9f9f9;">
                    <td style="padding:10px; font-weight:bold;"><?= $rm['room_no'] ?></td>
                    <td style="padding:10px;"><?= $rm['type'] ?></td>
                    <td style="padding:10px;">$<?= number_format($rm['price'], 2) ?></td>
                    <td style="padding:10px;"><span style="color:<?= $rm['status']=='available'?'#27ae60':'#d63031' ?>;"><?= strtoupper($rm['status']) ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- ACTIVE GUESTS -->
    <div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
        <h4 style="margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">👥 Currently Active Guests</h4>
        <table style="width:100%; border-collapse:collapse; font-size:0.85rem;">
            <thead>
                <tr style="text-align:left; color:#636e72;">
                    <th style="padding:10px;">Guest</th>
                    <th style="padding:10px;">Room</th>
                    <th style="padding:10px;">Check-in</th>
                    <th style="padding:10px;">Check-out</th>
                </tr>
            </thead>
            <tbody>
                <?php if($active_bookings->num_rows > 0): ?>
                    <?php while($ab = $active_bookings->fetch_assoc()): ?>
                    <tr style="border-bottom:1px solid #f9f9f9;">
                        <td style="padding:10px; font-weight:bold;"><?= htmlspecialchars($ab['guest_name']) ?></td>
                        <td style="padding:10px;"><?= $ab['room_no'] ?></td>
                        <td style="padding:10px;"><?= $ab['check_in'] ?></td>
                        <td style="padding:10px;"><?= $ab['check_out'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="padding:20px; text-align:center; color:#999;">No active guests.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- REQUEST HISTORY -->
<div style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); margin-top:20px;">
    <h4 style="margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">📋 Recent Requests (Approved/Rejected)</h4>
    <table style="width:100%; border-collapse:collapse; font-size:0.85rem;">
        <thead>
            <tr style="text-align:left; color:#636e72;">
                <th style="padding:10px;">Guest Name</th>
                <th style="padding:10px;">Phone</th>
                <th style="padding:10px;">Room</th>
                <th style="padding:10px;">Dates</th>
                <th style="padding:10px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($req = $requests->fetch_assoc()): ?>
            <tr style="border-bottom:1px solid #f9f9f9;">
                <td style="padding:10px;"><?= htmlspecialchars($req['guest_name']) ?></td>
                <td style="padding:10px;"><?= $req['phone'] ?></td>
                <td style="padding:10px;"><?= $req['room_no'] ?></td>
                <td style="padding:10px;"><?= $req['check_in'] ?> to <?= $req['check_out'] ?></td>
                <td style="padding:10px;">
                    <?php if($req['status']=='approved'): ?>
                        <span style="color:#27ae60; font-weight:bold;">✅ APPROVED</span>
                    <?php elseif($req['status']=='rejected'): ?>
                        <span style="color:#d63031; font-weight:bold;">❌ REJECTED</span>
                    <?php else: ?>
                        <span style="color:#f39c12; font-weight:bold;">⏳ PENDING</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
