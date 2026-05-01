<?php
require_once '../config/db.php';

// Stat queries
$hotel_id = (int)$_SESSION['hotel_id'];

$total_rooms   = $conn->query("SELECT COUNT(*) as total FROM rooms WHERE hotel_id = $hotel_id")->fetch_assoc()['total'];
$total_available = $conn->query("SELECT COUNT(*) as c FROM rooms WHERE status='available' AND hotel_id = $hotel_id")->fetch_assoc()['c'];
$active_guests = $conn->query("SELECT COUNT(*) as active FROM bookings WHERE status='active' AND hotel_id = $hotel_id")->fetch_assoc()['active'];
$pending_req   = $conn->query("SELECT COUNT(*) as c FROM booking_requests WHERE hotel_id = $hotel_id")->fetch_assoc()['c'];
$today_revenue = $conn->query("SELECT SUM(hotel_earnings) as total FROM finance WHERE DATE(payment_date) = CURDATE() AND hotel_id = $hotel_id AND payment_status='paid'")->fetch_assoc()['total'] ?? 0;
$month_revenue = $conn->query("SELECT SUM(hotel_earnings) as total FROM finance WHERE MONTH(payment_date) = MONTH(NOW()) AND hotel_id = $hotel_id AND payment_status='paid'")->fetch_assoc()['total'] ?? 0;

// Recent activity
$recent = $conn->query("SELECT b.guest_name, r.room_no, b.status, b.check_in, b.check_out 
                         FROM bookings b 
                         JOIN rooms r ON b.room_id = r.id 
                         WHERE b.hotel_id = $hotel_id
                         ORDER BY b.id DESC LIMIT 6");
?>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 35px;
    }
    .stat-card {
        background: white;
        padding: 24px 20px;
        border-radius: 15px;
        border-left: 5px solid;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.2s;
    }
    .stat-card:hover { transform: translateY(-3px); }
    .stat-card .label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #636e72;
        margin-bottom: 10px;
    }
    .stat-card .value {
        font-size: 2.2rem;
        font-weight: 800;
        color: #2d3436;
        line-height: 1;
    }
    .stat-card .sub { font-size: 0.78rem; color: #aaa; margin-top: 6px; }
    .stat-gold     { border-color: #d4af37; }
    .stat-blue     { border-color: #0984e3; }
    .stat-green    { border-color: #27ae60; }
    .stat-orange   { border-color: #e67e22; }
    .stat-purple   { border-color: #6c5ce7; }
    .stat-teal     { border-color: #00b894; }

    .section-title {
        font-size: 1rem; font-weight: 700; color: #2d3436;
        margin-bottom: 18px; display: flex; align-items: center; gap: 8px;
    }
    .activity-table { width: 100%; border-collapse: collapse; }
    .activity-table th {
        background: #f8f9fa; color: #2d3436; font-weight: 600;
        padding: 12px 15px; text-align: left; font-size: 0.85rem;
        border-bottom: 2px solid #eee;
    }
    .activity-table td { padding: 13px 15px; border-bottom: 1px solid #f0f0f0; color: #636e72; font-size: 0.9rem; }
    .status-pill {
        padding: 4px 10px; border-radius: 20px;
        font-size: 0.75rem; font-weight: 700; text-transform: capitalize;
    }
    .pill-active    { background: #e1f5fe; color: #01579b; }
    .pill-completed { background: #e8f5e9; color: #2e7d32; }
    .empty-msg { text-align: center; padding: 35px; color: #aaa; }
    .pending-alert {
        background: #fff3cd; border: 1px solid #ffc107;
        border-radius: 10px; padding: 14px 18px;
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 25px;
    }
    .pending-alert span { font-size: 0.9rem; color: #856404; font-weight: 500; }
    .pending-alert a {
        background: #ffc107; color: #1e272e;
        padding: 7px 16px; border-radius: 8px;
        text-decoration: none; font-weight: 700; font-size: 0.82rem;
    }
</style>

<!-- Pending Requests Alert -->
<?php if ($pending_req > 0): ?>
<div class="pending-alert">
    <span>📥 <strong><?= $pending_req ?> codsiyad cusub</strong> oo booking-ga sugaya ansixinta!</span>
    <a href="home.php?page=booking_requests">Review Now →</a>
</div>
<?php endif; ?>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card stat-gold">
        <div class="label">Total Rooms</div>
        <div class="value"><?= $total_rooms ?></div>
        <div class="sub"><?= $total_available ?> available now</div>
    </div>
    <div class="stat-card stat-blue">
        <div class="label">Active Guests</div>
        <div class="value"><?= $active_guests ?></div>
        <div class="sub">Currently checked in</div>
    </div>
    <div class="stat-card stat-orange">
        <div class="label">Pending Requests</div>
        <div class="value"><?= $pending_req ?></div>
        <div class="sub">Awaiting approval</div>
    </div>
    <div class="stat-card stat-green">
        <div class="label">Today's Revenue</div>
        <div class="value" style="font-size:1.7rem;">$<?= number_format($today_revenue, 0) ?></div>
        <div class="sub">Payments received today</div>
    </div>
    <div class="stat-card stat-teal">
        <div class="label">Monthly Revenue</div>
        <div class="value" style="font-size:1.7rem;">$<?= number_format($month_revenue, 0) ?></div>
        <div class="sub">This month total</div>
    </div>
</div>

<!-- Recent Activity -->
<div class="section-title">📋 Recent Booking Activity</div>
<table class="activity-table">
    <thead>
        <tr>
            <th>Guest Name</th>
            <th>Room</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($recent->num_rows > 0): ?>
            <?php while ($row = $recent->fetch_assoc()): ?>
            <tr>
                <td style="font-weight:600; color:#2d3436;"><?= htmlspecialchars($row['guest_name']) ?></td>
                <td>Room <strong><?= $row['room_no'] ?></strong></td>
                <td><?= date('d M Y', strtotime($row['check_in'])) ?></td>
                <td><?= date('d M Y', strtotime($row['check_out'])) ?></td>
                <td>
                    <span class="status-pill pill-<?= $row['status'] ?>"><?= $row['status'] ?></span>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="empty-msg">Ma jiraan dhaqdhaqaaqyo dhowaan dhacay.</td></tr>
        <?php endif; ?>
    </tbody>
</table>