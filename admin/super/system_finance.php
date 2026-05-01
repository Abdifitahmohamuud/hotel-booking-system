<?php
// super/system_finance.php
if (!isset($_SESSION['admin_id']) || $_SESSION['is_super'] != 1) exit();
require_once '../../config/db.php';

// Calculate Totals
$totals = $conn->query("
    SELECT 
        SUM(amount_paid) as gross_volume,
        SUM(system_fee) as total_system_earnings,
        SUM(hotel_earnings) as total_hotel_earnings
    FROM finance
    WHERE payment_status = 'paid'
")->fetch_assoc();

// Get breakdown by hotel
$hotel_stats = $conn->query("
    SELECT 
        h.name as hotel_name,
        h.commission_rate,
        COUNT(f.id) as total_bookings,
        SUM(f.amount_paid) as gross_volume,
        SUM(f.system_fee) as system_earnings,
        SUM(f.hotel_earnings) as hotel_earnings
    FROM hotels h
    LEFT JOIN finance f ON h.id = f.hotel_id AND f.payment_status = 'paid'
    GROUP BY h.id
    ORDER BY system_earnings DESC
");

// Global Transaction Log
$all_transactions = $conn->query("
    SELECT f.*, b.guest_name, r.room_no, h.name as hotel_name 
    FROM finance f 
    JOIN bookings b ON f.booking_id = b.id 
    JOIN rooms r ON b.room_id = r.id 
    JOIN hotels h ON f.hotel_id = h.id
    WHERE f.payment_status = 'paid'
    ORDER BY f.payment_date DESC 
    LIMIT 50
");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
    <h2>💰 System Financial Overview</h2>
</div>

<!-- Stats Cards -->
<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:20px; margin-bottom:30px;">
    
    <div style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); border-left:5px solid #2ecc71;">
        <p style="margin:0; color:#636e72; font-size:0.9rem; text-transform:uppercase; letter-spacing:1px; font-weight:600;">Gross Booking Volume</p>
        <h3 style="margin:10px 0 0 0; font-size:2rem; color:#2d3436;">$<?= number_format($totals['gross_volume'] ?? 0, 2) ?></h3>
        <p style="margin:5px 0 0 0; font-size:0.85rem; color:#a4b0be;">Total money processed</p>
    </div>

    <div style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); border-left:5px solid #d4af37;">
        <p style="margin:0; color:#636e72; font-size:0.9rem; text-transform:uppercase; letter-spacing:1px; font-weight:600;">System Revenue (Commissions)</p>
        <h3 style="margin:10px 0 0 0; font-size:2rem; color:#d4af37;">$<?= number_format($totals['total_system_earnings'] ?? 0, 2) ?></h3>
        <p style="margin:5px 0 0 0; font-size:0.85rem; color:#a4b0be;">Your platform profit</p>
    </div>

    <div style="background:#fff; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.05); border-left:5px solid #0984e3;">
        <p style="margin:0; color:#636e72; font-size:0.9rem; text-transform:uppercase; letter-spacing:1px; font-weight:600;">Hotels Payout</p>
        <h3 style="margin:10px 0 0 0; font-size:2rem; color:#2d3436;">$<?= number_format($totals['total_hotel_earnings'] ?? 0, 2) ?></h3>
        <p style="margin:5px 0 0 0; font-size:0.85rem; color:#a4b0be;">Money owed/paid to hotels</p>
    </div>

</div>

<!-- Breakdown Table -->
<h3 style="color:#1a1a2e; margin-bottom:15px;">Revenue by Hotel</h3>
<div style="background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.05); border-radius:10px; overflow:hidden; margin-bottom:40px;">
    <table style="width:100%; border-collapse:collapse;">
        <thead style="background:#1a1a2e; color:#fff;">
            <tr>
                <th style="padding:15px; text-align:left;">Hotel Name</th>
                <th style="padding:15px; text-align:left;">Commission Rate</th>
                <th style="padding:15px; text-align:left;">Total Bookings</th>
                <th style="padding:15px; text-align:left;">Gross Volume</th>
                <th style="padding:15px; text-align:left; color:#d4af37;">System Earnings</th>
                <th style="padding:15px; text-align:left;">Hotel Earnings</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $hotel_stats->data_seek(0);
            if($hotel_stats->num_rows > 0): ?>
                <?php while($row = $hotel_stats->fetch_assoc()): ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:15px; font-weight:600; color:#1a1a2e;">🏨 <?= htmlspecialchars($row['hotel_name']) ?></td>
                    <td style="padding:15px;"><?= $row['commission_rate'] ?>%</td>
                    <td style="padding:15px;"><?= $row['total_bookings'] ?></td>
                    <td style="padding:15px;">$<?= number_format($row['gross_volume'] ?? 0, 2) ?></td>
                    <td style="padding:15px; font-weight:bold; color:#d4af37;">$<?= number_format($row['system_earnings'] ?? 0, 2) ?></td>
                    <td style="padding:15px; color:#0984e3;">$<?= number_format($row['hotel_earnings'] ?? 0, 2) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" style="padding:20px; text-align:center; color:#999;">No financial data available yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- GLOBAL LOG -->
<h3 style="color:#1a1a2e; margin:40px 0 15px 0;">Recent Platform Transactions</h3>
<div style="background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.05); border-radius:10px; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
        <thead style="background:#2d3436; color:#fff;">
            <tr>
                <th style="padding:12px; text-align:left;">Date</th>
                <th style="padding:12px; text-align:left;">Hotel</th>
                <th style="padding:12px; text-align:left;">Guest</th>
                <th style="padding:12px; text-align:left;">Amount Paid</th>
                <th style="padding:12px; text-align:left; color:#d4af37;">System Cut</th>
                <th style="padding:12px; text-align:left;">Hotel Share</th>
            </tr>
        </thead>
        <tbody>
            <?php if($all_transactions->num_rows > 0): ?>
                <?php while($t = $all_transactions->fetch_assoc()): ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:12px; color:#666;"><?= date('M d, Y H:i', strtotime($t['payment_date'])) ?></td>
                    <td style="padding:12px; font-weight:600;"><?= htmlspecialchars($t['hotel_name']) ?></td>
                    <td style="padding:12px;"><?= htmlspecialchars($t['guest_name']) ?></td>
                    <td style="padding:12px;">$<?= number_format($t['amount_paid'], 2) ?></td>
                    <td style="padding:12px; font-weight:bold; color:#d4af37;">$<?= number_format($t['system_fee'], 2) ?></td>
                    <td style="padding:12px; color:#0984e3;">$<?= number_format($t['hotel_earnings'], 2) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" style="padding:20px; text-align:center; color:#999;">No transactions recorded.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
