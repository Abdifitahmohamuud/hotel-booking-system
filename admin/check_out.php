<?php
require_once '../config/db.php';

// --- PROCESS CHECKOUT ---
if (isset($_POST['process_checkout'])) {
    $booking_id     = intval($_POST['booking_id']);
    $room_id        = intval($_POST['room_id']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);

    // Validate payment method
    if (empty($payment_method)) {
        echo "<script>alert('Fadlan dooro habka lacag bixinta!');</script>";
    } else {
        $hotel_id = (int)$_SESSION['hotel_id'];
        $query  = "SELECT b.guest_name, b.check_in, r.price, h.commission_rate 
                   FROM bookings b 
                   JOIN rooms r ON b.room_id = r.id 
                   JOIN hotels h ON b.hotel_id = h.id 
                   WHERE b.id = $booking_id AND b.hotel_id = $hotel_id";
        $result = $conn->query($query);

        if ($row = $result->fetch_assoc()) {
            $guest_name    = $conn->real_escape_string($row['guest_name']);
            $check_in_date = new DateTime($row['check_in']);
            $today         = new DateTime(date('Y-m-d'));
            $days          = max(1, $check_in_date->diff($today)->days);
            $total_bill    = $days * $row['price'];
            $formatted_bill = number_format($total_bill, 2);
            
            // Calculate commission
            $commission_rate = (float)$row['commission_rate'];
            $system_fee = $total_bill * ($commission_rate / 100);
            $hotel_earnings = $total_bill - $system_fee;

            $insert_finance = "INSERT INTO finance (booking_id, hotel_id, guest_name, amount_paid, system_fee, hotel_earnings, stay_duration, payment_method, payment_status) 
                               VALUES ($booking_id, $hotel_id, '$guest_name', $total_bill, $system_fee, $hotel_earnings, $days, '$payment_method', 'paid')";

            if ($conn->query($insert_finance)) {
                $conn->query("UPDATE bookings SET status='completed', check_out=NOW() WHERE id=$booking_id");
                $conn->query("UPDATE rooms SET status='available' WHERE id=$room_id");
                echo "<script>alert('✅ Check-out Dhammaystiran!\\n----------------------------\\nMacmiilka: $guest_name\\nLacag Bixinta: $payment_method\\nWadarta Biilka: \$$formatted_bill\\nMaalmaha: $days'); window.location='home.php?page=check_out';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Khalad: Booking-ka lama helin.');</script>";
        }
    }
}

// Fetch active guests
$hotel_id = (int)$_SESSION['hotel_id'];
$occupants = $conn->query("SELECT b.*, r.room_no, r.id as room_id, r.type, r.price 
                            FROM bookings b 
                            JOIN rooms r ON b.room_id = r.id 
                            WHERE b.status = 'active' AND b.hotel_id = $hotel_id
                            ORDER BY b.check_in ASC");
?>

<style>
    .guest-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }
    .guest-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        transition: transform 0.2s;
    }
    .guest-card:hover { transform: translateY(-2px); }
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }
    .room-tag {
        background: #d4af37;
        color: white;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.9rem;
    }
    .price-tag {
        font-size: 0.9rem;
        font-weight: 700;
        color: #27ae60;
    }
    .guest-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2d3436;
        margin: 0 0 5px;
    }
    .guest-type {
        font-size: 0.85rem;
        color: #636e72;
        margin: 0 0 15px;
    }
    .checkin-box {
        background: #f8f9fa;
        border: 1px dashed #ddd;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #2d3436;
        margin-bottom: 18px;
    }
    .form-control-sm {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid #dfe6e9;
        border-radius: 8px;
        font-size: 0.9rem;
        box-sizing: border-box;
        margin-bottom: 12px;
        background: #fff;
        transition: border-color 0.3s;
    }
    .form-control-sm:focus { border-color: #d4af37; outline: none; }
    .btn-checkout {
        width: 100%;
        background: #27ae60;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        font-size: 0.95rem;
        transition: background 0.3s;
    }
    .btn-checkout:hover { background: #1e8449; }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #aaa;
        background: #fff;
        border-radius: 15px;
        border: 1px solid #eee;
    }
    .empty-state h3 { font-size: 1.2rem; margin-bottom: 8px; }
</style>

<div style="margin-bottom: 25px;">
    <h3 style="margin:0; color:#2d3436;">🛎️ Current Occupants — Check Out</h3>
    <p style="margin:6px 0 0; color:#636e72; font-size:0.9rem;">Select payment method and process checkout for each guest.</p>
</div>

<div class="guest-grid">
    <?php if ($occupants->num_rows > 0): ?>
        <?php while ($guest = $occupants->fetch_assoc()): ?>
            <div class="guest-card">
                <div class="card-header">
                    <span class="room-tag">Room <?= htmlspecialchars($guest['room_no']) ?></span>
                    <span class="price-tag">$<?= number_format($guest['price'], 2) ?>/night</span>
                </div>

                <h4 class="guest-name"><?= htmlspecialchars($guest['guest_name']) ?></h4>
                <p class="guest-type">📋 <?= htmlspecialchars($guest['type']) ?></p>

                <div class="checkin-box">
                    📅 <strong>Check-In:</strong> <?= date('d M, Y', strtotime($guest['check_in'])) ?>
                </div>

                <form action="" method="POST" onsubmit="return validateCheckout(this)">
                    <input type="hidden" name="booking_id" value="<?= $guest['id'] ?>">
                    <input type="hidden" name="room_id"    value="<?= $guest['room_id'] ?>">

                    <label style="display:block; font-size:0.85rem; font-weight:600; color:#2d3436; margin-bottom:6px;">💳 Nooca Lacag Bixinta:</label>
                    <select name="payment_method" class="form-control-sm" required>
                        <option value="">— Dooro —</option>
                        <option value="EVC Plus">EVC Plus</option>
                        <option value="eDahab">eDahab</option>
                        <option value="Premier Wallet">Premier Wallet</option>
                        <option value="Master Card">Master Card</option>
                        <option value="Visa Card">Visa Card</option>
                        <option value="Cash">Cash (Lacag Cadaan)</option>
                    </select>

                    <button type="submit" name="process_checkout" class="btn-checkout">
                        🔔 Fuli Check-Out & Xisaabi Biilka
                    </button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="empty-state" style="grid-column: 1 / -1;">
            <div style="font-size: 3rem; margin-bottom: 10px;">🏨</div>
            <h3>Hadda ma jiraan macaamiil</h3>
            <p>Dhamaan qolalka hotelku waa banaan yihiin.</p>
        </div>
    <?php endif; ?>
</div>

<script>
function validateCheckout(form) {
    let method = form.querySelector('[name="payment_method"]').value;
    if (!method) {
        alert('Fadlan dooro habka lacag bixinta!');
        return false;
    }
    return confirm('Ma hubtaa inaad ka saarto macmiilkan qolka oo aad xisaabiso biilka?');
}
</script>