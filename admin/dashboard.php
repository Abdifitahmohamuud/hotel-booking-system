<?php


require_once '../config/db.php';

// 1. Xisaabi wadarta qolalka (Total Rooms)
$rooms_query = $conn->query("SELECT COUNT(*) as total FROM rooms");
$total_rooms = $rooms_query->fetch_assoc()['total'];

// 2. Xisaabi dadka hadda deggan (Today's Active Guests)
$guests_query = $conn->query("SELECT COUNT(*) as active FROM bookings WHERE status = 'active'");
$active_guests = $guests_query->fetch_assoc()['active'];

// 3. Xisaabi dakhliga maanta (Today's Revenue ka imaanaya table-ka finance)
$revenue_query = $conn->query("SELECT SUM(amount_paid) as total FROM finance WHERE DATE(payment_date) = CURDATE()");
$today_revenue = $revenue_query->fetch_assoc()['total'] ?? 0;

// 4. Soo saar dhaqdhaqaaqyadii u dambeeyey (Recent Activities)
$recent_activities = $conn->query("SELECT b.guest_name, r.room_no, b.status 
                                    FROM bookings b 
                                    JOIN rooms r ON b.room_id = r.id 
                                    ORDER BY b.id DESC LIMIT 5");
?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; font-family: sans-serif;">
    <div style="background: #f8f9fa; padding: 20px; border-left: 5px solid #d4af37; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <h5 style="margin: 0; color: #636e72; font-size: 0.8rem; text-transform: uppercase;">Total Rooms</h5>
        <h3 style="margin: 10px 0 0; font-size: 1.8rem;"><?php echo $total_rooms; ?></h3>
    </div>
    
    <div style="background: #f8f9fa; padding: 20px; border-left: 5px solid #0984e3; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <h5 style="margin: 0; color: #636e72; font-size: 0.8rem; text-transform: uppercase;">Active Guests</h5>
        <h3 style="margin: 10px 0 0; font-size: 1.8rem;"><?php echo $active_guests; ?></h3>
    </div>
    
    <div style="background: #f8f9fa; padding: 20px; border-left: 5px solid #27ae60; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <h5 style="margin: 0; color: #636e72; font-size: 0.8rem; text-transform: uppercase;">Today's Revenue</h5>
        <h3 style="margin: 10px 0 0; font-size: 1.8rem;">$<?php echo number_format($today_revenue, 2); ?></h3>
    </div>
</div>

<h3 style="color: #2d3436; margin-bottom: 20px; font-family: sans-serif;">Recent Activities</h3>



<table style="width: 100%; border-collapse: collapse; font-family: sans-serif; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <thead>
        <tr style="background: #f1f2f6; text-align: left;">
            <th style="padding: 12px; border-bottom: 2px solid #ddd;">Guest Name</th>
            <th style="padding: 12px; border-bottom: 2px solid #ddd;">Room</th>
            <th style="padding: 12px; border-bottom: 2px solid #ddd;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($recent_activities->num_rows > 0): ?>
            <?php while($row = $recent_activities->fetch_assoc()): ?>
            <tr>
                <td style="padding: 12px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($row['guest_name']); ?></td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">Room <?php echo $row['room_no']; ?></td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">
                    <?php 
                        $status = $row['status'];
                        $bg = ($status == 'active') ? '#e1f5fe' : '#e8f5e9';
                        $color = ($status == 'active') ? '#01579b' : '#2e7d32';
                    ?>
                    <span style="background: <?php echo $bg; ?>; color: <?php echo $color; ?>; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; text-transform: capitalize;">
                        <?php echo $status; ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" style="padding: 20px; text-align: center; color: #999;">Ma jiraan dhaqdhaqaaqyo dhowaan dhacay.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>