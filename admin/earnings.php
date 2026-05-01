<?php
require_once '../config/db.php';

/**
 * Function lagu soo saaro wadarta lacagta iyo tirada dadka muddo cayiman
 */
function fetchFinanceData($conn, $condition = "1") {
    $hotel_id = (int)$_SESSION['hotel_id'];
    $sql = "SELECT SUM(hotel_earnings) as total_revenue, COUNT(id) as total_bookings 
            FROM finance 
            WHERE hotel_id = $hotel_id AND payment_status = 'paid' AND ($condition)";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

// 1. Xogta Maanta (Today)
$today = fetchFinanceData($conn, "DATE(payment_date) = CURDATE()");

// 2. Xogta Usbuucan (This Week)
$week = fetchFinanceData($conn, "payment_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)");

// 3. Xogta Bishan (1 Month)
$month = fetchFinanceData($conn, "payment_date >= DATE_SUB(NOW(), INTERVAL 1 MONTH)");

// 4. Xogta 3-da Bilood (3 Months)
$quarter = fetchFinanceData($conn, "payment_date >= DATE_SUB(NOW(), INTERVAL 3 MONTH)");

// 5. Xogta 6-da Bilood (Breakdown Table)
$six_months = fetchFinanceData($conn, "payment_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)");

// 6. Xogta Sanadka (Full Year 2026)
$year_2026 = fetchFinanceData($conn, "YEAR(payment_date) = 2026");

// 7. Recent Transactions (Log)
$hotel_id = (int)$_SESSION['hotel_id'];
$transactions = $conn->query("
    SELECT f.*, b.guest_name, r.room_no 
    FROM finance f 
    JOIN bookings b ON f.booking_id = b.id 
    JOIN rooms r ON b.room_id = r.id 
    WHERE f.hotel_id = $hotel_id 
    ORDER BY f.payment_date DESC 
    LIMIT 20
");
?>

<div style="font-family: sans-serif; background: #fdfdfd; padding: 10px;">
    <h3 style="margin-bottom: 25px; color: #2d3436;">💰 Financial Reports & Earnings</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 30px;">
        
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid #27ae60;">
            <span style="font-size: 0.8rem; color: #636e72; font-weight: bold;">TODAY</span>
            <h2 style="margin: 10px 0; color: #27ae60;">$<?= number_format($today['total_revenue'] ?? 0, 2) ?></h2>
        </div>

        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid #27ae60;">
            <span style="font-size: 0.8rem; color: #636e72; font-weight: bold;">THIS WEEK</span>
            <h2 style="margin: 10px 0; color: #27ae60;">$<?= number_format($week['total_revenue'] ?? 0, 2) ?></h2>
        </div>

        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid #2d3436;">
            <span style="font-size: 0.8rem; color: #636e72; font-weight: bold;">1 MONTH</span>
            <h2 style="margin: 10px 0; color: #2d3436;">$<?= number_format($month['total_revenue'] ?? 0, 2) ?></h2>
        </div>

        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid #2d3436;">
            <span style="font-size: 0.8rem; color: #636e72; font-weight: bold;">3 MONTHS</span>
            <h2 style="margin: 10px 0; color: #2d3436;">$<?= number_format($quarter['total_revenue'] ?? 0, 2) ?></h2>
        </div>

    </div>

    <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 30px;">
        <h4 style="margin-top: 0; color: #2d3436;">Recent Transaction History</h4>
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 0.9rem;">
            <thead style="background: #f8f9fa;">
                <tr>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #eee;">Date</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #eee;">Guest</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #eee;">Room</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #eee;">Total Paid</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #eee; color: #d63031;">System Fee</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #eee; color: #27ae60;">Your Earnings</th>
                </tr>
            </thead>
            <tbody>
                <?php while($t = $transactions->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px;"><?= date('M d, H:i', strtotime($t['payment_date'])) ?></td>
                    <td style="padding: 12px; font-weight: 500;"><?= htmlspecialchars($t['guest_name']) ?></td>
                    <td style="padding: 12px;"><?= htmlspecialchars($t['room_no']) ?></td>
                    <td style="padding: 12px;">$<?= number_format($t['amount_paid'], 2) ?></td>
                    <td style="padding: 12px; color: #d63031;">-$<?= number_format($t['system_fee'], 2) ?></td>
                    <td style="padding: 12px; font-weight: bold; color: #27ae60;">$<?= number_format($t['hotel_earnings'], 2) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 30px; text-align: right;">
        <button onclick="window.print()" style="padding: 12px 25px; background: #2d3436; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; display: inline-flex; align-items: center; gap: 8px;">
            🖨️ Print Financial Report
        </button>
    </div>
</div>