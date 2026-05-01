<?php
// super/super_dashboard.php
if (!isset($_SESSION['admin_id']) || $_SESSION['is_super'] != 1) exit();
require_once '../../config/db.php';

// Fetch quick stats
$total_hotels = $conn->query("SELECT COUNT(*) as c FROM hotels")->fetch_assoc()['c'];
$total_hotel_admins = $conn->query("SELECT COUNT(*) as c FROM hotel_admins")->fetch_assoc()['c'];
$total_bookings = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
?>

<div style="margin-bottom:30px;">
    <h2>📊 System Dashboard</h2>
    <p style="color:#636e72;">Welcome to the Grand Horizon Multi-Hotel Management System.</p>
</div>

<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:20px; margin-bottom:40px;">
    
    <div style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); text-align:center;">
        <div style="font-size:2.5rem; margin-bottom:10px;">🏢</div>
        <h3 style="margin:0; font-size:2rem; color:#1a1a2e;"><?= $total_hotels ?></h3>
        <p style="margin:5px 0 0 0; color:#636e72; font-size:0.9rem; text-transform:uppercase; font-weight:600;">Registered Hotels</p>
    </div>

    <div style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); text-align:center;">
        <div style="font-size:2.5rem; margin-bottom:10px;">🧑‍💼</div>
        <h3 style="margin:0; font-size:2rem; color:#1a1a2e;"><?= $total_hotel_admins ?></h3>
        <p style="margin:5px 0 0 0; color:#636e72; font-size:0.9rem; text-transform:uppercase; font-weight:600;">Hotel Admins</p>
    </div>

    <div style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); text-align:center;">
        <div style="font-size:2.5rem; margin-bottom:10px;">📅</div>
        <h3 style="margin:0; font-size:2rem; color:#1a1a2e;"><?= $total_bookings ?></h3>
        <p style="margin:5px 0 0 0; color:#636e72; font-size:0.9rem; text-transform:uppercase; font-weight:600;">Total Bookings</p>
    </div>

    <div style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); text-align:center;">
        <div style="font-size:2.5rem; margin-bottom:10px;">👥</div>
        <h3 style="margin:0; font-size:2rem; color:#1a1a2e;"><?= $total_users ?></h3>
        <p style="margin:5px 0 0 0; color:#636e72; font-size:0.9rem; text-transform:uppercase; font-weight:600;">Registered Users</p>
    </div>

</div>

<div style="background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
    <h3 style="margin-top:0; color:#1a1a2e; border-bottom:1px solid #eee; padding-bottom:15px; margin-bottom:20px;">⚡ Quick Actions</h3>
    
    <div style="display:flex; gap:15px;">
        <a href="home.php?page=manage_hotels" style="flex:1; text-align:center; padding:15px; background:#f4f7f6; color:#1a1a2e; text-decoration:none; border-radius:10px; font-weight:600; transition:background 0.3s;">
            ➕ Add New Hotel
        </a>
        <a href="home.php?page=manage_admins" style="flex:1; text-align:center; padding:15px; background:#f4f7f6; color:#1a1a2e; text-decoration:none; border-radius:10px; font-weight:600; transition:background 0.3s;">
            ➕ Add Hotel Admin
        </a>
        <a href="home.php?page=system_finance" style="flex:1; text-align:center; padding:15px; background:#f4f7f6; color:#1a1a2e; text-decoration:none; border-radius:10px; font-weight:600; transition:background 0.3s;">
            💰 View Finances
        </a>
    </div>
</div>
